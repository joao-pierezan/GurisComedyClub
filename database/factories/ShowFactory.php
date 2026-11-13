<?php

namespace Database\Factories;

use App\Enums\StatusShow;
use App\Models\Show;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Show>
 */
class ShowFactory extends Factory
{
    protected $model = Show::class;

    public function definition(): array
    {
        $titulos = [
            'Noite dos Guris: Stand Up Raiz',
            'Comédia Sem Filtro - Especial de Sexta',
            'Quinta das Risadas & Improviso',
            'Rindo Até 2027: Especial de Fim de Ano',
            'Open Mic Curitiba: Novos Talentos',
            'Solo do Riso: Piadas Inéditas',
            'Terapia Coletiva com Comediantes',
            'Guris Comedy Night Show',
        ];

        $tipos = ['Stand Up', 'Open Mic', 'Solo', 'Improviso', 'Dueto', 'Especial'];

        return [
            'titulo' => fake()->randomElement($titulos),
            'tipo' => fake()->randomElement($tipos),
            'data_hora' => fake()->dateTimeBetween('now', '+2 months'),
            'limite_pessoas' => fake()->randomElement([80, 100, 120, 150]),
            'preco_base' => fake()->randomElement([35.00, 45.00, 50.00, 65.00, 80.00]),
            'status' => fake()->randomElement(StatusShow::cases()),
        ];
    }

    public function agendado(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusShow::AGENDADO,
            'data_hora' => fake()->dateTimeBetween('+1 days', '+1 month'),
        ]);
    }

    public function encerrado(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusShow::ENCERRADO,
            'data_hora' => fake()->dateTimeBetween('-1 month', '-1 days'),
        ]);
    }
}
