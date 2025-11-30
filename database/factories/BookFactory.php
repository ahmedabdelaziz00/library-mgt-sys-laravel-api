<?php

namespace Database\Factories;

use App\Models\Author;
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
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'isbn' => $this->faker->unique()->isbn13(),
            'author_id' => \App\Models\Author::inRandomOrder()->first()?->id ?? Author::factory(), // ينشئ Author تلقائيًا لو مش موجود
            'genre' => $this->faker->randomElement(['Action', 'Fantasy', 'Science', 'History', 'Technology']),
            'published_at' => $this->faker->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
            'total_copies' => $total = $this->faker->numberBetween(1, 20),
            'available_copies' => $this->faker->numberBetween(0, $total),
            'cover_image' => null, // أو صورة وهمية لو عايز
            'price' => $this->faker->randomFloat(2, 50, 300),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
