<?php

namespace Database\Factories;

use App\Models\category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<category>
 */
class CategoryFactory extends Factory
{
    
    public function definition(): array
    {
        $name = Str::of(fake()->words(2, true))
            ->limit(15, '')
            ->trim()
            ->__toString();

        return [
            'name' => $name,
            'description' => fake()->sentence(),
            'slug' => Str::limit(Str::slug($name . '-' . Str::random(8)), 20, ''),
        ];
    }
}
