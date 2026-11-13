<?php

namespace Database\Factories;

use App\Enums\NomePlano;
use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plano>
 */
class PlanoFactory extends Factory
{
    protected $model = Plano::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->randomElement([NomePlano::VIP, NomePlano::VIP_PLUS]),
            'valor_mensal' => fake()->randomElement([49.90, 89.90]),
            'permite_camarote' => fake()->boolean(),
        ];
    }
}
