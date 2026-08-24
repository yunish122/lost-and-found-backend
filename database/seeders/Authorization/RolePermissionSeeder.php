<?php

namespace Database\Seeders\Authorization;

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

        $adminPermissions = Permission::query()->get();
        $userPermissions = [
            'borrow-request.view',
        ];

        $admin = Role::findOrCreate('admin', 'web');
        $user = Role::findOrCreate('user', 'web');

        $admin->syncPermissions($adminPermissions);
        $user->syncPermissions(Permission::query()->whereIn('name', $userPermissions)->get());
    }
}
