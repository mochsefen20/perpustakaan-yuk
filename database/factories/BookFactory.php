<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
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
            'category_id' => Category::inRandomOrder()->first()->id,
            'title' => fake()->sentence(4), // Judul buku 4 kata
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'year_published' => fake()->year(),
            'stock' => fake()->numberBetween(1, 20),
            'description' => fake()->paragraph(3),
            'isbn' => fake()->unique()->isbn13(),
        ];
    }
}
