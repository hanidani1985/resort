<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\ContractTemplate;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\Site;
use App\Notifications\ContractSignatureRequest;
use App\Services\ContractRenderer;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;

class ContractsController extends Controller
{
    public function generate(Request $request, ServiceBooking $booking, ContractRenderer $renderer): RedirectResponse
    {
        $this->authorize('manage_contracts');
        $this->ensureSiteContext($booking->service);

        $validated = $request->validate([
            'signer_name' => ['required', 'string', 'max:255'],
            'signer_email' => ['required', 'email', 'max:255'],
        ]);

        $template = $this->resolveTemplate($booking->service);

        if (! $template) {
            return Redirect::back()->withErrors(['contract' => 'No contract template available.']);
        }

        $html = $renderer->render($template, [
            'booking' => $booking,
            'service' => $booking->service,
        ]);

        $pdfPath = $renderer->toPdf($html);

        $contract = $booking->contract()->create([
            'template_id' => $template->id,
            'rendered_html' => $html,
            'pdf_path' => $pdfPath,
            'status' => 'pending_signature',
            'signer_name' => $validated['signer_name'],
            'signer_email' => $validated['signer_email'],
        ]);

        Notification::route('mail', $validated['signer_email'])
            ->notify(new ContractSignatureRequest($contract));

        return Redirect::route('service-bookings.show', $booking)->with('status', 'Contract generated and email sent.');
    }

    public function sign(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('manage_contracts');

        $booking = $contract->booking()->with('service')->firstOrFail();
        $this->ensureSiteContext($booking->service);

        $validated = $request->validate([
            'signer_name' => ['required', 'string', 'max:255'],
            'signer_email' => ['required', 'email', 'max:255'],
        ]);

        $contract->update([
            'status' => 'signed',
            'signer_name' => $validated['signer_name'],
            'signer_email' => $validated['signer_email'],
            'signed_at' => Carbon::now(),
        ]);

        return Redirect::route('service-bookings.show', $booking)->with('status', 'Contract signed.');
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
