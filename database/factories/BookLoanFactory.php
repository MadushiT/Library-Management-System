<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\BookLoan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookLoan>
 */
class BookLoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $borrowedAt = fake()->dateTimeBetween('-3 months', 'now');
        $dueDate = fake()->dateTimeBetween($borrowedAt, '+30 days');
        $returnedAt = fake()->optional(0.7)->dateTimeBetween($borrowedAt, $dueDate);

        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'borrowed_at' => $borrowedAt,
            'due_date' => $dueDate,
            'returned_at' => $returnedAt,
        ];
    }

    /**
     * Indicate that the book loan has been returned.
     */
    public function returned(): static
    {
        return $this->state(fn(array $attributes) => [
            'returned_at' => fake()->dateTimeBetween($attributes['borrowed_at'], $attributes['due_date']),
        ]);
    }

    /**
     * Indicate that the book loan is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn(array $attributes) => [
            'returned_at' => null,
            'due_date' => fake()->dateTimeBetween('-30 days', 'now'),
        ]);
    }
}
