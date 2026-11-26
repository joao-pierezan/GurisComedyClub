<?php

namespace Database\Factories;

use App\Enums\StatusIngresso;
use App\Enums\TipoIngresso;
use App\Models\IngressoReserva;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class IngressoReservaFactory extends Factory
{
    protected $model = IngressoReserva::class;

    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::inRandomOrder()->first()?->id ?? Usuario::factory(),
            'show_id' => Show::inRandomOrder()->first()?->id ?? Show::factory(),
            'espaco_id' => null,
            'tipo_ingresso' => fake()->randomElement(TipoIngresso::cases()),
            'valor' => fake()->randomFloat(2, 35, 100),
            'qr_code' => fake()->uuid(),
            'status' => fake()->randomElement(StatusIngresso::cases()),
            'data_reserva' => fake()->dateTimeBetween('-1 month', 'now'),
            'expira_em' => fake()->dateTimeBetween('now', '+2 days'),
        ];
    }
}
