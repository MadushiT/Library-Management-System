<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'auther_name' => fake()->name(),
            'price' => fake()->randomFloat(2, 5, 100),
            'description' => fake()->paragraph(),
            'quantity' => fake()->numberBetween(1, 50),
            'book_img' => fake()->imageUrl(640, 480, 'books', true, 'Book'),
            'auther_img' => fake()->imageUrl(640, 480, 'people', true, 'Author'),
            'category_id' => category::factory(),
        ];
    }
}
