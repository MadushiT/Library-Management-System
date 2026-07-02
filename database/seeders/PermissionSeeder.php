<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $guardName = 'web';

        $permissions = [
            // Category permissions
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            // Book permissions
            'view books',
            'create books',
            'edit books',
            'delete books',

            // Author permissions
            'view authors',
            'create authors',
            'edit authors',
            'delete authors',

            // BookLoan permissions
            'view book loans',
            'view own book loans',
            'create book loans',
            'edit book loans',
            'delete book loans',

            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Role & Permission 
            'manage roles',
            'manage permissions',
        ];

        collect($permissions)
            ->each(fn(string $permission) => Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => $guardName,
            ]));
    }
}
