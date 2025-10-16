<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::firstOrCreate(['name' => 'manage_services', 'guard_name' => 'web']);
    Permission::firstOrCreate(['name' => 'view_unified_bookings', 'guard_name' => 'web']);
});

it('renders the locations index for authorized users', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $user->givePermissionTo('manage_services');

    $response = $this->actingAs($user)
        ->withHeaders(['Host' => 'dive.local.test'])
        ->get('http://dive.local.test/dashboard/locations');

    $response->assertStatus(200);
});

it('creates a location record', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $user->givePermissionTo('manage_services');

    $response = $this->actingAs($user)
        ->withHeaders(['Host' => 'dive.local.test'])
        ->post('http://dive.local.test/dashboard/locations', [
            'name' => 'Harbor Pier',
            'type' => 'harbor',
            'lat' => -9.8,
            'lng' => 119.5,
            'area' => 'East Sumba',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('locations', ['name' => 'Harbor Pier']);
});
