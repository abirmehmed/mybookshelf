<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'author_id' => \App\Models\Author::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'rating' => fake()->numberBetween(1, 5),
            'status' => fake()->randomElement(['reading', 'completed', 'want_to_read']),
        ];
    }
}
