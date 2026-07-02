<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $guardName = 'web';

        collect(['admin', 'user', 'receptionist'])
            ->each(fn (string $role) => Role::firstOrCreate([
                'name' => $role,
                'guard_name' => $guardName,
            ]));
    }
}
