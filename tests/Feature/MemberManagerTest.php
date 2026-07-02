<?php

use App\Models\User;
use App\Models\BookLoan;
use App\Livewire\MemberManager;
use Livewire\Livewire;
use Database\Seeders\RoleSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed([
        RoleSeeder::class,
        PermissionSeeder::class,
        RolePermissionSeeder::class,
    ]);
});

test('guests are forbidden to view members', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    Livewire::actingAs($user)
        ->test(MemberManager::class)
        ->call('viewMember', $user->id)
        ->assertStatus(403);
});

test('authorized staff can view member list and search', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $member1 = User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
    $member2 = User::factory()->create(['name' => 'Jane Smith', 'email' => 'jane@example.com']);

    Livewire::actingAs($admin)
        ->test(MemberManager::class)
        ->assertOk()
        ->assertViewHas('members', fn ($members) => $members->count() >= 2)
        ->set('search', 'John')
        ->assertViewHas('members', function ($members) {
            return $members->count() === 1 && $members->first()->name === 'John Doe';
        })
        ->set('search', 'jane@example.com')
        ->assertViewHas('members', function ($members) {
            return $members->count() === 1 && $members->first()->name === 'Jane Smith';
        });
});

test('authorized staff can view member loan details modal', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $member = User::factory()->create();
    $loan = BookLoan::factory()->create(['user_id' => $member->id]);

    Livewire::actingAs($admin)
        ->test(MemberManager::class)
        ->assertSet('showViewModal', false)
        ->call('viewMember', $member->id)
        ->assertSet('showViewModal', true)
        ->assertSet('viewingMemberId', $member->id)
        ->assertSet('viewingMember.id', $member->id)
        ->call('closeViewModal')
        ->assertSet('showViewModal', false)
        ->assertSet('viewingMemberId', null);
});
