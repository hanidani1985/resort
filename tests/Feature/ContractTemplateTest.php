<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    foreach (['manage_contracts', 'manage_services', 'view_unified_bookings'] as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
});

it('shows contract templates index for authorized users', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $user->givePermissionTo('manage_contracts');

    $response = $this->actingAs($user)
        ->withHeaders(['Host' => 'dive.local.test'])
        ->get('http://dive.local.test/dashboard/contract-templates');

    $response->assertStatus(200);
});
