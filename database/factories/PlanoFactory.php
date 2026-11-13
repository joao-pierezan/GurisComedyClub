<?php

namespace Database\Factories;

use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlanoFactory extends Factory
{
    protected $model = Plano::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->randomElement(['VIP', 'VIP_PLUS']),
            'valor_mensal' => fake()->randomElement([49.90, 89.90]),
            'permite_camarote' => fake()->boolean(),
        ];
    }
}
