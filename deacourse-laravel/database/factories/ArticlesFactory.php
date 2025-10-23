<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticlesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentences(3, true),
            'description' => fake()->paragraph(2, true),
            'tag' => fake()->word(1, true)
        ];
    }
}
