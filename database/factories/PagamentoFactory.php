<?php

namespace Database\Factories;

use App\Models\Pagamento;
use App\Models\Usuario;
use App\Models\IngressoReserva;
use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;

class PagamentoFactory extends Factory
{
    protected $model = Pagamento::class;

    public function definition(): array
    {
        $origens = ['INGRESSO', 'MENSALIDADE'];
        $metodos = ['PIX', 'CARTAO_CREDITO', 'CARTAO_DEBITO', 'DINHEIRO'];
        $status = ['PENDENTE', 'PAGO', 'RECUSADO', 'REEMBOLSADO'];

        return [
            'usuario_id' => Usuario::inRandomOrder()->first()?->id ?? Usuario::factory(),
            'ingresso_reserva_id' => IngressoReserva::inRandomOrder()->first()?->id,
            'plano_id' => Plano::inRandomOrder()->first()?->id,
            'origem' => fake()->randomElement($origens),
            'metodo_pagamento' => fake()->randomElement($metodos),
            'valor' => fake()->randomFloat(2, 30, 150),
            'data_pagamento' => fake()->dateTimeBetween('-1 month', 'now'),
            'status' => fake()->randomElement($status),
            'numero_nf' => 'NF-' . fake()->numerify('#####'),
            'link_nf' => fake()->url(),
        ];
    }
}
