<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ServiceBooking;
use App\Models\Voucher;
use App\Models\Site;
use App\Services\VoucherSigner;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VouchersController extends Controller
{
    public function index(Request $request): View
    {
        if (! Auth::user()->can('view_billing')) {
            abort(403);
        }

        $site = app(Site::class);

        $query = Voucher::query()->with(['booking.service.site']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . $request->input('code') . '%');
        }

        if ($site && $site->is_active && $site->id) {
            $query->whereHas('booking', function ($builder) use ($site) {
                $builder->where('site_id', $site->id);
            });
        }

        $vouchers = $query->orderByDesc('created_at')->paginate(20);

        return view('dashboard.vouchers.index', compact('vouchers'));
    }

    public function issue(ServiceBooking $booking, VoucherSigner $signer): RedirectResponse
    {
        $this->authorize('issue_voucher');
        $this->ensureSiteContext($booking);

        if ($booking->voucher) {
            return Redirect::back()->withErrors(['voucher' => 'Voucher already issued.']);
        }

        $token = $signer->sign([
            'booking_id' => $booking->id,
            'service_id' => $booking->service_id,
            'nbf' => Carbon::now()->timestamp,
            'exp' => Carbon::now()->addDays(30)->timestamp,
        ]);

        $booking->voucher()->create([
            'code' => Str::upper(Str::random(8)),
            'qr_token' => $token,
            'status' => 'issued',
            'valid_from' => Carbon::now(),
            'valid_to' => Carbon::now()->addDays(30),
        ]);

        return Redirect::route('service-bookings.show', $booking)->with('status', 'Voucher issued.');
    }

    public function verify(Request $request, VoucherSigner $signer): JsonResponse
    {
        $token = $request->query('token');

        if (! $token) {
            return response()->json(['valid' => false, 'message' => 'Missing token'], 400);
        }

        $claims = $signer->verify($token);

        if (! $claims) {
            return response()->json(['valid' => false], 200);
        }

        $voucher = Voucher::query()->where('qr_token', $token)->first();

        return response()->json([
            'valid' => true,
            'voucher' => $voucher,
            'claims' => $claims,
        ]);
    }

    public function redeem(Request $request, VoucherSigner $signer): JsonResponse
    {
        $this->authorize('redeem_voucher');

        $validated = $request->validate([
            'token' => ['required', 'string'],
        ]);

        $claims = $signer->verify($validated['token']);

        if (! $claims) {
            return response()->json(['success' => false, 'message' => 'Invalid token'], 422);
        }

        $voucher = Voucher::query()->where('qr_token', $validated['token'])->first();

        if (! $voucher) {
            return response()->json(['success' => false, 'message' => 'Voucher not found'], 404);
        }

        if ($voucher->status === 'redeemed') {
            return response()->json(['success' => false, 'message' => 'Voucher already redeemed'], 409);
        }

        $voucher->update([
            'status' => 'redeemed',
        ]);

        return response()->json(['success' => true]);
    }

    private function authorize(string $ability): void
    {
        if (! Auth::user()->can($ability)) {
            abort(403);
        }
    }

    private function ensureSiteContext(ServiceBooking $booking): void
    {
        $site = app(Site::class);

        if ($booking->site_id !== $site->id) {
            abort(404);
        }
    }
}
