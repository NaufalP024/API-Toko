<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'price' => fake()->randomFloat(2, 1000, 100000),
            'description' => fake()->sentence(),
            'stock' => fake()->numberBetween(1, 100),
        ];
    }
}
