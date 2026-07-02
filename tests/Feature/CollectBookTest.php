<?php

use App\Models\User;
use App\Models\Book;
use App\Models\BookLoan;
use App\Livewire\CollectBook;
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

test('unauthorized users cannot access or process book returns', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $loan = BookLoan::factory()->create(['returned_at' => null]);

    Livewire::actingAs($user)
        ->test(CollectBook::class)
        ->call('confirmReturn', $loan->id)
        ->assertStatus(403);
});

test('authorized staff can search book loans', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $user1 = User::factory()->create(['name' => 'SearchMember']);
    $user2 = User::factory()->create(['name' => 'OtherMember']);

    $book1 = Book::factory()->create(['title' => 'SearchBookTitle']);
    $book2 = Book::factory()->create(['title' => 'OtherBookTitle']);

    $loan1 = BookLoan::factory()->create(['user_id' => $user1->id, 'book_id' => $book1->id, 'returned_at' => null]);
    $loan2 = BookLoan::factory()->create(['user_id' => $user2->id, 'book_id' => $book2->id, 'returned_at' => null]);

    Livewire::actingAs($admin)
        ->test(CollectBook::class)
        ->set('search', 'SearchMember')
        ->assertViewHas('loans', function ($loans) use ($loan1) {
            return $loans->count() === 1 && $loans->first()->id === $loan1->id;
        })
        ->set('search', 'SearchBookTitle')
        ->assertViewHas('loans', function ($loans) use ($loan1) {
            return $loans->count() === 1 && $loans->first()->id === $loan1->id;
        });
});

test('authorized staff can filter book loans by status', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $activeLoan = BookLoan::factory()->create([
        'returned_at' => null,
        'due_date' => Carbon::tomorrow(),
    ]);
    $overdueLoan = BookLoan::factory()->create([
        'returned_at' => null,
        'due_date' => Carbon::yesterday(),
    ]);
    $returnedLoan = BookLoan::factory()->create([
        'returned_at' => Carbon::today(),
    ]);

    Livewire::actingAs($admin)
        ->test(CollectBook::class)
        ->set('filterStatus', 'all')
        ->assertViewHas('loans', fn ($loans) => $loans->count() === 3)
        ->set('filterStatus', 'active')
        ->assertViewHas('loans', fn ($loans) => $loans->count() === 2) // Active + Overdue
        ->set('filterStatus', 'overdue')
        ->assertViewHas('loans', function ($loans) use ($overdueLoan) {
            return $loans->count() === 1 && $loans->first()->id === $overdueLoan->id;
        })
        ->set('filterStatus', 'returned')
        ->assertViewHas('loans', function ($loans) use ($returnedLoan) {
            return $loans->count() === 1 && $loans->first()->id === $returnedLoan->id;
        });
});

test('authorized staff can confirm and process book returns', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $book = Book::factory()->create(['quantity' => 2]);
    $loan = BookLoan::factory()->create([
        'book_id' => $book->id,
        'returned_at' => null,
    ]);

    Livewire::actingAs($admin)
        ->test(CollectBook::class)
        // Check confirmation modal flow
        ->assertSet('showConfirmModal', false)
        ->call('confirmReturn', $loan->id)
        ->assertSet('selectedLoanId', $loan->id)
        ->assertSet('showConfirmModal', true)
        ->assertSet('selectedLoan.id', $loan->id)
        // Test cancelling
        ->call('cancelReturn')
        ->assertSet('selectedLoanId', null)
        ->assertSet('showConfirmModal', false)
        // Open modal again
        ->call('confirmReturn', $loan->id)
        // Process return
        ->call('processReturn')
        ->assertSet('showConfirmModal', false)
        ->assertSet('selectedLoanId', null);

    $loan->refresh();
    expect($loan->returned_at)->not->toBeNull();

    $book->refresh();
    expect($book->quantity)->toBe(3); // Incremented
});
