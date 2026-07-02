<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $guardName = 'web';

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $allPermissions = Permission::where('guard_name', $guardName)->get();

        // Admin all permission
        $adminRole = Role::findByName('admin', $guardName);
        $adminRole->syncPermissions($allPermissions);

        // User read only permission
        $userRole = Role::findByName('user', $guardName);
        $userRole->syncPermissions([
            'view categories',
            'view books',
            'view authors',
            'view own book loans',
        ]);

        // Receptionist all permission
        $receptionistRole = Role::findByName('receptionist', $guardName);
        $receptionistRole->syncPermissions($allPermissions);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
