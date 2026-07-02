<?php

use App\Models\User;
use App\Models\Book;
use App\Models\BookLoan;
use App\Livewire\OverdueBooksTable;
use Livewire\Livewire;
use Carbon\Carbon;

test('overdue books table displays list of overdue loans', function () {
    $user = User::factory()->create();
    $book1 = Book::factory()->create(['title' => 'Overdue Book 1']);
    $book2 = Book::factory()->create(['title' => 'Overdue Book 2']);
    $book3 = Book::factory()->create(['title' => 'Active Book']);

    // Overdue loan 1
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $book1->id,
        'due_date' => Carbon::today()->subDays(5),
        'returned_at' => null,
    ]);

    // Overdue loan 2
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $book2->id,
        'due_date' => Carbon::today()->subDays(2),
        'returned_at' => null,
    ]);

    // Active/Non-overdue loan
    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $book3->id,
        'due_date' => Carbon::today()->addDays(5),
        'returned_at' => null,
    ]);

    Livewire::test(OverdueBooksTable::class)
        ->assertOk()
        ->assertViewHas('overdueLoans', function ($overdueLoans) {
            return $overdueLoans->count() === 2 &&
                $overdueLoans->first()->book->title === 'Overdue Book 1'; // Order by due_date asc
        });
});
