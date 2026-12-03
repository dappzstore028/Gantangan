<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BirdClassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word().' '.fake()->randomNumber(3),
            'description' => fake()->sentence(6),
        ];
    }
}
