<?php

namespace Database\Seeders;

use App\Models\ContractTemplate;
use App\Models\Location;
use App\Models\Service;
use App\Models\ServicePricingRule;
use App\Models\ServiceSession;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $site = Site::firstOrCreate(
            ['host' => 'dive.local.test'],
            [
                'name' => 'Dive Demo',
                'theme' => 'default',
                'settings_json' => [
                    'currency' => 'USD',
                ],
                'is_active' => true,
            ]
        );

        $permissions = [
            'role create', 'role view', 'role edit', 'role delete',
            'permission create', 'permission view', 'permission edit', 'permission delete',
            'resort create', 'resort view', 'resort edit', 'resort delete',
            'resortdata create', 'resortdata view', 'resortdata edit', 'resortdata delete',
            'user create', 'user view', 'user edit', 'user delete',
            'bcn create', 'bcn view', 'bcn edit', 'bcn delete',
            'manage_services', 'edit_service_prices', 'view_unified_bookings',
            'issue_voucher', 'redeem_voucher', 'manage_contracts', 'view_billing',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $allPermissions = Permission::pluck('name')->toArray();

        $roles = [
            'Developer' => $allPermissions,
            'Admin' => $allPermissions,
            'Manager' => [
                'resort view', 'resort create', 'resort edit', 'resort delete',
                'resortdata view', 'resortdata create', 'resortdata edit', 'resortdata delete',
                'bcn view', 'bcn create', 'bcn edit', 'bcn delete',
                'user view', 'user edit',
                'manage_services', 'edit_service_prices', 'view_billing',
            ],
            'Owner' => [
                'resort view',
                'resortdata view', 'resortdata create', 'resortdata edit', 'resortdata delete',
                'bcn view',
            ],
            'Staff' => [
                'redeem_voucher',
            ],
            'Finance' => [
                'view_billing',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
            $role->syncPermissions($rolePermissions);
        }

        $user = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'TempPass!2024',
                'email_verified_at' => now(),
            ]
        );

        $user->syncRoles(['Developer']);

        $airport = Location::firstOrCreate(
            ['slug' => 'sumba-airport'],
            [
                'name' => 'Sumba Airport',
                'type' => 'airport',
                'lat' => -9.6700000,
                'lng' => 119.4880000,
                'area' => 'Southwest Sumba',
            ]
        );

        $resortLocation = Location::firstOrCreate(
            ['slug' => 'paradise-resort'],
            [
                'name' => 'Paradise Resort',
                'type' => 'resort',
                'lat' => -9.7080000,
                'lng' => 119.4200000,
                'area' => 'Wanokaka',
            ]
        );

        $service = Service::firstOrCreate(
            ['slug' => 'motorbike-rental-airport-resort'],
            [
                'site_id' => $site->id,
                'category' => 'rentsumba',
                'name' => 'Motorbike Rental (Airport ↔ Resort)',
                'description' => 'Airport pickup and drop-off motorbike rental package.',
                'status' => 'active',
                'default_duration_min' => 120,
                'capacity' => 6,
                'start_location_id' => $airport->id,
                'end_location_id' => $resortLocation->id,
            ]
        );

        $service->fill([
            'site_id' => $site->id,
            'start_location_id' => $airport->id,
            'end_location_id' => $resortLocation->id,
        ])->save();

        ServicePricingRule::firstOrCreate(
            [
                'service_id' => $service->id,
                'tier' => 'public',
                'currency' => 'USD',
                'price_minor' => 6500,
            ],
            [
                'tax_rate' => 10,
                'priority' => 10,
                'active' => true,
            ]
        );

        ServiceSession::firstOrCreate(
            [
                'service_id' => $service->id,
                'starts_at' => now()->addDay()->setTime(8, 0),
            ],
            [
                'ends_at' => now()->addDay()->setTime(12, 0),
                'capacity' => 6,
                'status' => 'scheduled',
            ]
        );

        ContractTemplate::firstOrCreate(
            ['name' => 'Default Service Contract'],
            [
                'scope' => 'global',
                'body_md' => <<<'MD'
## Service Agreement

Thank you for choosing **{{ $service->name }}**.

- Booking reference: {{ $booking->id }}
- Service date: {{ optional($booking->session?->starts_at)->format('Y-m-d H:i') ?? 'TBA' }}

Please review and sign to confirm the agreement.
MD,
                'status' => 'active',
            ]
        );

        $this->call(DemoDataSeeder::class);
    }
}
