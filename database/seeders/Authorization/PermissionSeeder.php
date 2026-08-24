<?php

namespace Database\Seeders\Authorization;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'user.view',
            'user.create',
            'user.update',
            'user.delete',
            'instrument.view',
            'instrument.create',
            'instrument.update',
            'instrument.delete',
            'instrument-type.view',
            'instrument-type.create',
            'instrument-type.update',
            'instrument-type.delete',
            'borrow-request.create',
            'borrow-request.view',
            'borrow-request.accept',
            'borrow-request.reject',
        ];

        foreach ($permissions as $permissionName) {
            $exists = Permission::query()
                ->where('name', $permissionName)
                ->where('guard_name', 'web')
                ->exists();

            if (! $exists) {
                Permission::create([
                    'name' => $permissionName,
                    'guard_name' => 'web',
                ]);
            }
        }
    }
}
