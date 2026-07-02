<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class UserRolePermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // $this->ensurePermissionPivotModelIdsUseUuids();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = $this->user('Admin User', 'admin@example.com');
        $admin->syncRoles(['admin']);
        $admin->syncPermissions([]);

        $receptionist = $this->user('Receptionist User', 'receptionist@example.com');
        $receptionist->syncRoles(['receptionist']);
        $receptionist->syncPermissions([]);

        $member = $this->user('Member User', 'user@example.com');
        $member->syncRoles(['user']);
        $member->syncPermissions([]);

        User::query()
            ->whereNotIn('email', [
                $admin->email,
                $receptionist->email,
                $member->email,
            ])
            ->get()
            ->each(function (User $user): void {
                $user->syncRoles(['user']);
                $user->syncPermissions([]);
            });

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    private function user(string $name, string $email): User
    {
        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->forceFill([
                'name' => $name,
                'password' => 'password',
                'phoneNo' => fake()->numberBetween(10000000, 99999999),
                'email_verified_at' => now(),
            ])->save();
        }

        return $user;
    }

    private function ensurePermissionPivotModelIdsUseUuids(): void
    {
        $database = DB::getDatabaseName();
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $rolePivotKey = $columnNames['role_pivot_key'] ?? 'role_id';
        $permissionPivotKey = $columnNames['permission_pivot_key'] ?? 'permission_id';
        $modelMorphKey = $columnNames['model_morph_key'];

        $this->ensurePivotModelIdUsesUuid(
            $database,
            $tableNames['model_has_roles'],
            $rolePivotKey,
            $modelMorphKey,
        );

        $this->ensurePivotModelIdUsesUuid(
            $database,
            $tableNames['model_has_permissions'],
            $permissionPivotKey,
            $modelMorphKey,
        );
    }

    private function ensurePivotModelIdUsesUuid(
        string $database,
        string $table,
        string $pivotKey,
        string $modelMorphKey,
    ): void {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $column = DB::selectOne(
            'select DATA_TYPE as data_type from INFORMATION_SCHEMA.COLUMNS where LOWER(TABLE_SCHEMA) = LOWER(?) and TABLE_NAME = ? and COLUMN_NAME = ?',
            [$database, $table, $modelMorphKey],
        );

        if (! $column) {
            return;
        }

        $columnArray = array_change_key_case((array) $column, CASE_LOWER);
        $dataType = strtolower($columnArray['data_type'] ?? '');

        if (in_array($dataType, ['char', 'varchar'], true)) {
            return;
        }

        
        DB::statement("ALTER TABLE `{$table}` DROP PRIMARY KEY");
        DB::statement("ALTER TABLE `{$table}` MODIFY `{$modelMorphKey}` CHAR(36) NOT NULL");
        DB::statement("ALTER TABLE `{$table}` ADD PRIMARY KEY (`{$pivotKey}`, `{$modelMorphKey}`, `model_type`)");
    }
}
