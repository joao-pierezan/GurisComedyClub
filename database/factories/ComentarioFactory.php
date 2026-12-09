<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ComentarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nota'  => fake()->randomFloat(1, 0, 10), 
            'texto' => fake()->sentence(8),
        ];
    }
}