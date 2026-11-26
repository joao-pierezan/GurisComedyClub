<?php

namespace Database\Factories;

use App\Enums\MetodoPagamento;
use App\Enums\OrigemPagamento;
use App\Enums\StatusPagamento;
use App\Models\IngressoReserva;
use App\Models\Pagamento;
use App\Models\Plano;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class PagamentoFactory extends Factory
{
    protected $model = Pagamento::class;

    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::inRandomOrder()->first()?->id ?? Usuario::factory(),
            'ingresso_reserva_id' => IngressoReserva::inRandomOrder()->first()?->id,
            'plano_id' => Plano::inRandomOrder()->first()?->id,
            'origem' => fake()->randomElement(OrigemPagamento::cases()),
            'metodo_pagamento' => fake()->randomElement(MetodoPagamento::cases()),
            'valor' => fake()->randomFloat(2, 30, 150),
            'data_pagamento' => fake()->dateTimeBetween('-1 month', 'now'),
            'status' => fake()->randomElement(StatusPagamento::cases()),
            'numero_nf' => 'NF-'.fake()->numerify('#####'),
            'link_nf' => fake()->url(),
        ];
    }
}
