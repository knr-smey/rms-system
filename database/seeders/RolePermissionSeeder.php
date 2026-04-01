<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'products.view_any',
            'products.view',
            'products.create',
            'products.update',
            'products.delete',
        ];

        $createdPermissions = collect($permissions)
            ->map(fn (string $permission): Permission => Permission::findOrCreate($permission, 'web'));

        $superAdminRole = Role::findOrCreate('super_admin', 'web');
        $adminRole = Role::findOrCreate('admin', 'web');
        $staffRole = Role::findOrCreate('staff', 'web');

        $superAdminRole->syncPermissions($createdPermissions);
        $adminRole->syncPermissions($createdPermissions);
        $staffRole->syncPermissions(
            Permission::query()
                ->where('guard_name', 'web')
                ->whereIn('name', ['products.view_any', 'products.view'])
                ->get()
        );

        $superAdmin = User::updateOrCreate(
            ['email' => env('SUPER_ADMIN_EMAIL', 'superadmin@gmail.com')],
            [
                'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
                'password' => Hash::make(env('SUPER_ADMIN_PASSWORD', 'password')),
            ]
        );

        $superAdmin->syncRoles(['super_admin']);

        $admin = User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => env('ADMIN_NAME', 'System Admin'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            ]
        );

        $admin->syncRoles(['admin']);
    }
}
