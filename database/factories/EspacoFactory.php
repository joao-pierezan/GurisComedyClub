<?php

namespace Database\Factories;

use App\Models\Espaco;
use Illuminate\Database\Eloquent\Factories\Factory;

class EspacoFactory extends Factory
{
    protected $model = Espaco::class;

    public function definition(): array
    {
        $tipo = fake()->randomElement(['MESA', 'CAMAROTE']);
        $num = fake()->numberBetween(1, 50);

        return [
            'descricao' => $tipo === 'MESA' ? "Mesa {$num}" : "Camarote {$num}",
            'numero' => $num,
            'tipo' => $tipo,
            'capacidade' => $tipo === 'MESA' ? fake()->randomElement([2, 4, 6]) : fake()->randomElement([8, 10]),
        ];
    }
}
