<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;


class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'genre_id' => Genre::factory(),

            'title' => fake()->sentence(3),

            'author' => fake()->name(),

            'year' => fake()->numberBetween(1500, 2026),

            'synopsis' => fake()->paragraph(),
        ];
    }
}