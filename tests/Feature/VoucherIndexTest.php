<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (['view_billing', 'manage_services', 'view_unified_bookings'] as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
});

it('shows voucher list for billing users', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $user->givePermissionTo('view_billing');

    $response = $this->actingAs($user)
        ->withHeaders(['Host' => 'dive.local.test'])
        ->get('http://dive.local.test/dashboard/vouchers');

    $response->assertStatus(200);
});
