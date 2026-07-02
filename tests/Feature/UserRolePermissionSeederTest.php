<?php

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserRolePermissionSeeder;

//run all required seeders
test('seeded application users receive their expected roles', function () {
    $this->seed([
        RoleSeeder::class,
        PermissionSeeder::class,
        RolePermissionSeeder::class,
        UserRolePermissionSeeder::class,
        UserRolePermissionSeeder::class,
    ]);

    //create a user before running the role assignment seeder
    expect(User::where('email', 'admin@example.com')->first()->hasRole('admin'))->toBeTrue()
        ->and(User::where('email', 'receptionist@example.com')->first()->hasRole('receptionist'))->toBeTrue()
        ->and(User::where('email', 'user@example.com')->first()->hasRole('user'))->toBeTrue();
});

test('existing users without a special account role are assigned user role', function () {

    //create a user before running the role assignment seeder
    $existingUser = User::factory()->create([
        'email' => 'member-two@example.com',
    ]);
 
    //run the seeders to create roles,permissions,assign roles to users
    $this->seed([
        RoleSeeder::class,
        PermissionSeeder::class,
        RolePermissionSeeder::class,
        UserRolePermissionSeeder::class,
    ]);

    //reload the user to get the latest data from the db
    $existingUser->refresh();

    //verify that the user was assigned the default "user" role and one role assinged
    expect($existingUser->hasRole('user'))->toBeTrue()
        ->and($existingUser->roles)->toHaveCount(1);
});
