<?php

use App\Models\User;
use App\Models\Book;
use App\Models\BookLoan;
use App\Livewire\Dashboard;
use Livewire\Livewire;
use Carbon\Carbon;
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

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard page', function () {
    $user = User::factory()->create();
    $this->actingAs($user);


    $response = $this->get(route('dashboard'));
    $response->assertOk();
});



test('member role dashboard displays personal loan statistics', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $activeBook = Book::factory()->create();
    $overdueBook = Book::factory()->create();
    $returnedBook = Book::factory()->create();

    // Active loan
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $activeBook->id,
        'returned_at' => null,
        'due_date' => Carbon::tomorrow(),
    ]);

    // Overdue loan
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $overdueBook->id,
        'returned_at' => null,
        'due_date' => Carbon::yesterday(),
    ]);

    // Returned loan
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $returnedBook->id,
        'returned_at' => Carbon::today(),
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->assertOk()
        ->assertViewHas('isUser', true)
        ->assertViewHas('activeCount', 2)
        ->assertViewHas('overdueCount', 1)
        ->assertViewHas('totalCount', 3);
});

test('admin role dashboard displays system-wide reports and supports sorting', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    // Create system loans
    BookLoan::factory()->create([
        'returned_at' => null,
        'due_date' => Carbon::tomorrow(),
        'borrowed_at' => Carbon::today(),
    ]);
    BookLoan::factory()->create([
        'returned_at' => null,
        'due_date' => Carbon::yesterday(),
        'borrowed_at' => Carbon::today(),
    ]);

    Livewire::actingAs($admin)
        ->test(Dashboard::class)
        ->assertOk()
        ->assertViewHas('borrowedCount', 2)
        ->assertViewHas('overdueCount', 1)
        // Default sortBy is weekly
        ->assertSet('sortBy', 'weekly')
        // Test daily sort
        ->set('sortBy', 'daily')
        ->assertSet('sortBy', 'daily')
        ->assertViewHas('periodLabel', 'last 7 days')
        // Test invalid sort resets to default
        ->set('sortBy', 'invalid_option')
        ->assertSet('sortBy', 'weekly');
});