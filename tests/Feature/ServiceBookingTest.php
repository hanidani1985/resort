<?php

use App\Models\Service;
use App\Models\ServicePricingRule;
use App\Models\Site;
use App\Models\User;
use App\Services\VoucherSigner;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

it('creates a booking with proforma invoice', function () {
    config(['services.vouchers.secret' => 'test-secret']);

    app(PermissionRegistrar::class)->forgetCachedPermissions();

    Permission::firstOrCreate(['name' => 'manage_services', 'guard_name' => 'web']);
    Permission::firstOrCreate(['name' => 'view_unified_bookings', 'guard_name' => 'web']);

    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $user->givePermissionTo(['manage_services', 'view_unified_bookings']);

    $site = Site::create([
        'host' => 'dive.local.test',
        'name' => 'Demo',
        'is_active' => true,
    ]);

    $service = Service::create([
        'site_id' => $site->id,
        'category' => 'rentsumba',
        'name' => 'Motorbike Rental',
        'slug' => Str::slug('motorbike-rental-'.Str::random(4)),
        'status' => 'active',
    ]);

    ServicePricingRule::create([
        'service_id' => $service->id,
        'tier' => 'public',
        'currency' => 'USD',
        'price_minor' => 5000,
        'priority' => 5,
        'active' => true,
    ]);

    config(['app.url' => 'http://dive.local.test']);

    $response = $this->actingAs($user)
        ->withHeaders(['Host' => 'dive.local.test'])
        ->post('http://dive.local.test/dashboard/service-bookings', [
            'service_id' => $service->id,
            'date' => Carbon::now()->toDateString(),
            'currency' => 'USD',
            'tier' => 'public',
        ]);

    $response->assertRedirect();

    $this->assertDatabaseCount('service_bookings', 1);
    $this->assertDatabaseCount('invoices', 1);

    $booking = $service->bookings()->first();
    expect($booking->status)->toBe('pending');
    expect($booking->invoices()->first()->type)->toBe('proforma');
});
