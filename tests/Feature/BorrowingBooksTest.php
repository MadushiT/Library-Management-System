<?php

use App\Models\User;
use App\Models\Book;
use App\Models\BookLoan;
use App\Livewire\BorrowingBooks;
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

test('guests are not allowed to view borrowing books', function () {
    Livewire::test(BorrowingBooks::class)
        ->assertStatus(403);
});

test('admin role cannot view borrowing books because of user role authorization', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Livewire::actingAs($admin)
        ->test(BorrowingBooks::class)
        ->assertStatus(403);
});

test('user role can view borrowing books component', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    Livewire::actingAs($user)
        ->test(BorrowingBooks::class)
        ->assertOk()
        ->assertViewHas('loans');
});

test('user can search their borrowed books by title or author', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $book1 = Book::factory()->create(['title' => 'Searchable Book', 'auther_name' => 'Specific Author']);
    $book2 = Book::factory()->create(['title' => 'Another Book', 'auther_name' => 'Generic Author']);

    BookLoan::factory()->create(['user_id' => $user->id, 'book_id' => $book1->id]);
    BookLoan::factory()->create(['user_id' => $user->id, 'book_id' => $book2->id]);

    Livewire::actingAs($user)
        ->test(BorrowingBooks::class)
        ->set('search', 'Searchable')
        ->assertViewHas('loans', function ($loans) {
            return $loans->count() === 1 && $loans->first()->book->title === 'Searchable Book';
        })
        ->set('search', 'Specific Author')
        ->assertViewHas('loans', function ($loans) {
            return $loans->count() === 1 && $loans->first()->book->title === 'Searchable Book';
        });
});

test('user can filter their borrowed books by status', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $activeBook = Book::factory()->create();
    $overdueBook = Book::factory()->create();
    $returnedBook = Book::factory()->create();

    // Active
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $activeBook->id,
        'returned_at' => null,
        'due_date' => Carbon::tomorrow(),
    ]);

    // Overdue
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $overdueBook->id,
        'returned_at' => null,
        'due_date' => Carbon::yesterday(),
    ]);

    // Returned
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $returnedBook->id,
        'returned_at' => Carbon::today(),
    ]);

    Livewire::actingAs($user)
        ->test(BorrowingBooks::class)
        // All filter
        ->assertSet('filterStatus', 'all')
        ->assertViewHas('loans', fn ($loans) => $loans->count() === 3)
        // Active filter
        ->call('setFilterStatus', 'active')
        ->assertViewHas('loans', function ($loans) use ($activeBook) {
            return $loans->count() === 2; // Active includes overdue since overdue returned_at is null
        })
        // Overdue filter
        ->call('setFilterStatus', 'overdue')
        ->assertViewHas('loans', function ($loans) use ($overdueBook) {
            return $loans->count() === 1 && $loans->first()->book_id === $overdueBook->id;
        })
        // Returned filter
        ->call('setFilterStatus', 'returned')
        ->assertViewHas('loans', function ($loans) use ($returnedBook) {
            return $loans->count() === 1 && $loans->first()->book_id === $returnedBook->id;
        });
});
