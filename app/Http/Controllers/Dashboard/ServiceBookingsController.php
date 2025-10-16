<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\ContractTemplate;
use App\Models\Invoice;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\ServiceSession;
use App\Models\Site;
use App\Notifications\InvoicePaidNotification;
use App\Notifications\ServiceBookingConfirmed;
use App\Services\ContractRenderer;
use App\Services\PriceResolver;
use App\Services\VoucherSigner;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceBookingsController extends Controller
{
    public function store(Request $request, PriceResolver $priceResolver): RedirectResponse
    {
        $this->authorize('manage_services');

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'session_id' => ['nullable', 'exists:service_sessions,id'],
            'date' => ['required', 'date'],
            'session_starts_at' => ['nullable', 'date'],
            'tier' => ['nullable', 'in:public,member,owner,partner'],
            'currency' => ['required', 'string', 'size:3'],
            'notes' => ['nullable', 'string'],
            'location_start' => ['nullable', 'integer'],
            'location_end' => ['nullable', 'integer'],
            'total_minor' => ['nullable', 'numeric', 'min:0'],
        ]);

        $service = Service::query()->findOrFail($validated['service_id']);
        $this->ensureSiteContext($service);

        $session = null;
        if (! empty($validated['session_id'])) {
            $session = ServiceSession::query()->findOrFail($validated['session_id']);

            if ($session->service_id !== $service->id) {
                return Redirect::back()->withErrors(['session_id' => 'Session does not belong to the selected service.']);
            }

            if ($session->capacity !== null && $session->booked >= $session->capacity) {
                return Redirect::back()->withErrors(['session_id' => 'Session is at full capacity.']);
            }
        }

        $bookingDate = $session?->starts_at ?? Carbon::parse($validated['session_starts_at'] ?? $validated['date']);

        $quote = $priceResolver->quote($service, $bookingDate, [
            'tier' => $validated['tier'] ?? 'public',
            'currency' => strtoupper($validated['currency']),
            'location_pair' => $this->resolveLocationPair($validated),
        ]);

        if (! $quote) {
            return Redirect::back()->withErrors(['service_id' => 'No pricing rule matched the request.']);
        }

        $priceMinor = $validated['total_minor'] ?? $quote['price_minor'];

        if (! $session) {
            $durationMinutes = $service->default_duration_min ?? 60;
            $startsAt = Carbon::parse($validated['session_starts_at'] ?? $validated['date']);
            $endsAt = (clone $startsAt)->addMinutes($durationMinutes);

            $session = ServiceSession::create([
                'service_id' => $service->id,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'capacity' => $service->capacity,
                'status' => 'scheduled',
            ]);
        }

        $booking = DB::transaction(function () use ($service, $session, $validated, $priceMinor, $quote) {
            /** @var ServiceBooking $booking */
            $booking = ServiceBooking::create([
                'service_id' => $service->id,
                'session_id' => $session?->id,
                'site_id' => $service->site_id,
                'status' => 'pending',
                'total_minor' => $priceMinor,
                'currency' => $quote['currency'],
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($session) {
                $session->increment('booked');
            }

            $booking->invoices()->create([
                'type' => 'proforma',
                'number' => $this->generateInvoiceNumber(),
                'totals_json' => [
                    'subtotal_minor' => $priceMinor,
                    'tax_rate' => $quote['tax_rate'],
                ],
                'status' => 'pending',
            ]);

            return $booking;
        });

        return Redirect::route('service-bookings.show', $booking)->with('status', 'Service booking created.');
    }

    public function show(ServiceBooking $booking): View
    {
        $this->authorize('view_unified_bookings');

        $this->ensureSiteContext($booking->service);

        $booking->load(['service', 'session', 'invoices', 'voucher', 'contract']);

        return view('dashboard.service_bookings.show', compact('booking'));
    }

    public function showModal(ServiceBooking $booking)
    {
        $this->authorize('view_unified_bookings');

        $this->ensureSiteContext($booking->service);

        $booking->load(['service.site', 'session', 'voucher', 'contract']);

        return view('dashboard.service_bookings.modals.show', compact('booking'));
    }

    public function markPaid(
        Request $request,
        ServiceBooking $booking,
        VoucherSigner $voucherSigner,
        ContractRenderer $contractRenderer
    ): RedirectResponse {
        $this->authorize('view_billing');

        $this->ensureSiteContext($booking->service);

        $results = DB::transaction(function () use ($booking, $voucherSigner, $contractRenderer) {
            /** @var Invoice|null $invoice */
            $invoice = $booking->invoices()->latest()->first();

            if ($invoice) {
                $invoice->update([
                    'status' => 'paid',
                    'type' => 'final',
                ]);
            }

            $booking->update(['status' => 'confirmed']);

            $voucher = $booking->voucher;

            if (! $voucher) {
                $token = $voucherSigner->sign([
                    'booking_id' => $booking->id,
                    'service_id' => $booking->service_id,
                    'nbf' => Carbon::now()->timestamp,
                    'exp' => Carbon::now()->addDays(30)->timestamp,
                ]);

                $voucher = $booking->voucher()->create([
                    'code' => Str::upper(Str::random(8)),
                    'qr_token' => $token,
                    'status' => 'issued',
                    'valid_from' => Carbon::now(),
                    'valid_to' => Carbon::now()->addDays(30),
                ]);
            }

            $contract = $booking->contract;

            if (! $contract) {
                $template = $this->resolveTemplate($booking->service);

                if ($template) {
                    $html = $contractRenderer->render($template, [
                        'booking' => $booking,
                        'service' => $booking->service,
                    ]);

                    $pdfPath = $contractRenderer->toPdf($html);

                    $contract = $booking->contract()->create([
                        'template_id' => $template->id,
                        'rendered_html' => $html,
                        'pdf_path' => $pdfPath,
                    ]);
                }
            }

            return [$invoice?->fresh(), $booking->fresh(['service', 'voucher', 'contract']), $voucher, $contract];
        });

        [$invoice, $freshBooking] = $results;

        $recipient = config('mail.from.address');

        if ($recipient) {
            if ($invoice) {
                Notification::route('mail', $recipient)->notify(new InvoicePaidNotification($invoice));
            }

            Notification::route('mail', $recipient)->notify(new ServiceBookingConfirmed($freshBooking));
        }

        return Redirect::route('service-bookings.show', $freshBooking)->with('status', 'Booking marked as paid.');
    }

    public function updateSessionDates(Request $request)
    {
        $this->authorize('manage_services');

        $validated = $request->validate([
            'id' => ['required', 'exists:service_sessions,id'],
            'start' => ['required', 'date'],
            'end' => ['required', 'date'],
        ]);

        $session = ServiceSession::findOrFail($validated['id']);
        $this->ensureSiteContext($session->service);

        $session->starts_at = Carbon::parse($validated['start']);
        $session->ends_at = Carbon::parse($validated['end']);
        $session->save();

        return response()->json(['status' => 'ok']);
    }

    private function authorize(string $ability): void
    {
        if (! Auth::user()->can($ability)) {
            abort(403);
        }
    }

    private function ensureSiteContext(Service $service): void
    {
        $site = app(Site::class);

        if ($service->site_id !== $site->id) {
            abort(404);
        }
    }

    private function resolveLocationPair(array $validated): ?array
    {
        if (empty($validated['location_start']) && empty($validated['location_end'])) {
            return null;
        }

        return [
            'start' => $validated['location_start'] ?? null,
            'end' => $validated['location_end'] ?? null,
        ];
    }

    private function generateInvoiceNumber(): string
    {
        return 'RS-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
    }

    private function resolveTemplate(Service $service): ?ContractTemplate
    {
        $siteId = $service->site_id;

        return ContractTemplate::query()
            ->where('status', 'active')
            ->where(function ($query) use ($service, $siteId) {
                $query->where(function ($siteQuery) use ($siteId) {
                    $siteQuery->where('scope', 'site')->where('site_id', $siteId);
                })
                ->orWhere(function ($serviceQuery) use ($service) {
                    $serviceQuery->where('scope', 'service')->where('service_id', $service->id);
                })
                ->orWhere('scope', 'global');
            })
            ->orderByRaw("FIELD(scope, 'service', 'site', 'global')")
            ->first();
    }
}
