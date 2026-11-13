<?php

namespace Database\Factories;

use App\Models\Show;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShowFactory extends Factory
{
    protected $model = Show::class;

    public function definition(): array
    {
        $titulos = [
            'Noite de Stand Up',
            'Comédia dos Guris',
            'Solo do Riso',
            'Quinta das Gargalhadas',
            'Open Mic Night',
            'Especial de Comédia',
        ];

        $tipos = ['Stand Up', 'Solo', 'Open Mic', 'Improviso'];
        $status = ['AGENDADO', 'EM_ANDAMENTO', 'ENCERRADO', 'CANCELADO'];

        return [
            'titulo' => fake()->randomElement($titulos),
            'tipo' => fake()->randomElement($tipos),
            'data_hora' => fake()->dateTimeBetween('-1 month', '+1 month'),
            'limite_pessoas' => fake()->randomElement([80, 100, 120, 150]),
            'preco_base' => fake()->randomFloat(2, 30, 80),
            'status' => fake()->randomElement($status),
        ];
    }
}
