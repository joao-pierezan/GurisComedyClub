<?php

namespace Database\Factories;

use App\Enums\TipoEspaco;
use App\Models\Espaco;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Espaco>
 */
class EspacoFactory extends Factory
{
    protected $model = Espaco::class;

    public function definition(): array
    {
        $tipo = fake()->randomElement([TipoEspaco::MESA, TipoEspaco::CAMAROTE]);
        $numero = fake()->unique()->numberBetween(1, 1000);

        return [
            'descricao' => $tipo === TipoEspaco::MESA ? "Mesa {$numero}" : "Camarote {$numero}",
            'numero' => $numero,
            'tipo' => $tipo,
            'capacidade' => $tipo === TipoEspaco::MESA ? fake()->randomElement([2, 4, 6]) : fake()->randomElement([8, 10, 12]),
        ];
    }

    public function mesa(?int $numero = null): static
    {
        return $this->state(function (array $attributes) use ($numero) {
            $num = $numero ?? fake()->unique()->numberBetween(1, 500);
            return [
                'descricao' => "Mesa {$num}",
                'numero' => $num,
                'tipo' => TipoEspaco::MESA,
                'capacidade' => fake()->randomElement([2, 4, 6]),
            ];
        });
    }

    public function camarote(?int $numero = null): static
    {
        return $this->state(function (array $attributes) use ($numero) {
            $num = $numero ?? fake()->unique()->numberBetween(1, 100);
            return [
                'descricao' => "Camarote {$num}",
                'numero' => $num,
                'tipo' => TipoEspaco::CAMAROTE,
                'capacidade' => fake()->randomElement([8, 10, 12]),
            ];
        });
    }
}
