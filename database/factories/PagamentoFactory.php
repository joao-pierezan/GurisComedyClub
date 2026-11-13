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

/**
 * @extends Factory<Pagamento>
 */
class PagamentoFactory extends Factory
{
    protected $model = Pagamento::class;

    public function definition(): array
    {
        $status = fake()->randomElement(StatusPagamento::cases());
        $isPago = $status === StatusPagamento::PAGO;

        return [
            'usuario_id' => Usuario::factory(),
            'ingresso_reserva_id' => null,
            'plano_id' => null,
            'origem' => OrigemPagamento::INGRESSO,
            'metodo_pagamento' => fake()->randomElement(MetodoPagamento::cases()),
            'valor' => fake()->randomElement([35.00, 45.00, 60.00, 89.90]),
            'data_pagamento' => $isPago ? fake()->dateTimeBetween('-1 month', 'now') : null,
            'status' => $status,
            'numero_nf' => $isPago ? 'NF-' . fake()->unique()->numerify('######') : null,
            'link_nf' => $isPago ? 'https://nfe.guriscomedy.com/comprovante/' . fake()->unique()->uuid() : null,
        ];
    }

    public function pago(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StatusPagamento::PAGO,
            'data_pagamento' => fake()->dateTimeBetween('-1 month', 'now'),
            'numero_nf' => 'NF-' . fake()->unique()->numerify('######'),
            'link_nf' => 'https://nfe.guriscomedy.com/comprovante/' . fake()->unique()->uuid(),
        ]);
    }

    public function paraIngresso(?IngressoReserva $ingresso = null): static
    {
        return $this->state(function (array $attributes) use ($ingresso) {
            $item = $ingresso ?? IngressoReserva::factory()->create();
            return [
                'usuario_id' => $item->usuario_id,
                'ingresso_reserva_id' => $item->id,
                'plano_id' => null,
                'origem' => OrigemPagamento::INGRESSO,
                'valor' => $item->valor,
            ];
        });
    }

    public function paraMensalidade(?Plano $plano = null, ?Usuario $usuario = null): static
    {
        return $this->state(function (array $attributes) use ($plano, $usuario) {
            $pl = $plano ?? Plano::first() ?? Plano::factory()->create();
            $user = $usuario ?? Usuario::factory()->socio($pl)->create();
            return [
                'usuario_id' => $user->id,
                'ingresso_reserva_id' => null,
                'plano_id' => $pl->id,
                'origem' => OrigemPagamento::MENSALIDADE,
                'valor' => $pl->valor_mensal > 0 ? $pl->valor_mensal : 49.90,
            ];
        });
    }
}
