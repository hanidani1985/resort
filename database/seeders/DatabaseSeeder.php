<?php

namespace Database\Seeders;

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

        Site::firstOrCreate(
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
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $user->syncRoles(['Developer']);
    }
}
