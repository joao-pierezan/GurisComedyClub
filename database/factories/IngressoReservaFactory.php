<?php

namespace Database\Factories;

use App\Enums\StatusIngresso;
use App\Enums\TipoIngresso;
use App\Models\Espaco;
use App\Models\IngressoReserva;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<IngressoReserva>
 */
class IngressoReservaFactory extends Factory
{
    protected $model = IngressoReserva::class;

    public function definition(): array
    {
        $status = fake()->randomElement(StatusIngresso::cases());

        return [
            'usuario_id' => Usuario::factory(),
            'show_id' => Show::factory(),
            'espaco_id' => Espaco::factory(),
            'tipo_ingresso' => fake()->randomElement(TipoIngresso::cases()),
            'valor' => fake()->randomElement([35.00, 45.00, 60.00, 80.00, 100.00]),
            'qr_code' => $status !== StatusIngresso::CANCELADA ? (string) Str::uuid() : null,
            'status' => $status,
            'data_reserva' => fake()->dateTimeBetween('-1 month', 'now'),
            'expira_em' => fake()->dateTimeBetween('+1 day', '+5 days'),
        ];
    }

    public function confirmada(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusIngresso::CONFIRMADA,
            'qr_code' => (string) Str::uuid(),
        ]);
    }

    public function utilizada(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusIngresso::UTILIZADA,
            'qr_code' => (string) Str::uuid(),
        ]);
    }

    public function emNegociacao(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusIngresso::EM_NEGOCIACAO,
            'qr_code' => null,
        ]);
    }

    public function cancelada(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusIngresso::CANCELADA,
            'qr_code' => null,
        ]);
    }
}
