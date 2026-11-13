<?php

namespace Database\Factories;

use App\Models\IngressoReserva;
use App\Models\Usuario;
use App\Models\Show;
use App\Models\Espaco;
use Illuminate\Database\Eloquent\Factories\Factory;

class IngressoReservaFactory extends Factory
{
    protected $model = IngressoReserva::class;

    public function definition(): array
    {
        $tipos = ['COMUM', 'VIP', 'VIP_PLUS'];
        $status = ['EM_NEGOCIACAO', 'CONFIRMADA', 'CANCELADA', 'UTILIZADA'];

        return [
            'usuario_id' => Usuario::inRandomOrder()->first()?->id ?? Usuario::factory(),
            'show_id' => Show::inRandomOrder()->first()?->id ?? Show::factory(),
            'espaco_id' => Espaco::inRandomOrder()->first()?->id,
            'tipo_ingresso' => fake()->randomElement($tipos),
            'valor' => fake()->randomFloat(2, 35, 100),
            'qr_code' => fake()->uuid(),
            'status' => fake()->randomElement($status),
            'data_reserva' => fake()->dateTimeBetween('-1 month', 'now'),
            'expira_em' => fake()->dateTimeBetween('now', '+2 days'),
        ];
    }
}
