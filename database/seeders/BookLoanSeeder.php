<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookLoan;
use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use App\Models\Author;
use Carbon\Carbon;

class BookLoanSeeder extends Seeder
{
    public function run(): void
    {
        $createdUsers = User::factory()->count(15)->create();

        $categories = Category::factory()->count(15)->create();

        $authors = Author::factory()->count(15)->create();

        $books = Book::factory()->count(50)->recycle($categories)->create();

        // Ensure some books have 0, 1, and 2 quantities to test the states
        if ($books->count() >= 3) {
            $books[0]->update(['quantity' => 0]);
            $books[1]->update(['quantity' => 1]);
            $books[2]->update(['quantity' => 2]);
            $books[3]->update(['quantity' => 3]);
            $books[4]->update(['quantity' => 4]);
            $books[5]->update(['quantity' => 5]);

        }

        BookLoan::factory()->count(10)->recycle($createdUsers)->recycle($books)->create();

        $member = User::firstOrNew(['email' => 'user@example.com']);

        if (! $member->exists) {
            $member->forceFill([
                'name' => 'Member User',
                'password' => 'password',
                'phoneNo' => fake()->numberBetween(10000000, 99999999),
                'email_verified_at' => now(),
            ])->save();
        }

        $today = Carbon::today();

        BookLoan::create([
            'user_id' => $member->id,
            'book_id' => $books[0]->id,
            'borrowed_at' => $today->copy()->subDays(5),
            'due_date' => $today->copy()->addDays(9),
            'returned_at' => null,
        ]);

        BookLoan::create([
            'user_id' => $member->id,
            'book_id' => $books[1]->id,
            'borrowed_at' => $today->copy()->subDays(21),
            'due_date' => $today->copy()->subDays(7),
            'returned_at' => null,
        ]);

        BookLoan::create([
            'user_id' => $member->id,
            'book_id' => $books[2]->id,
            'borrowed_at' => $today->copy()->subDays(35),
            'due_date' => $today->copy()->subDays(21),
            'returned_at' => $today->copy()->subDays(24),
        ]);
    }
}
