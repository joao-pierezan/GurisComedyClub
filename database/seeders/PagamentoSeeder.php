<?php

namespace Database\Seeders;

use App\Enums\MetodoPagamento;
use App\Enums\OrigemPagamento;
use App\Enums\StatusPagamento;
use App\Enums\TipoPerfil;
use App\Models\IngressoReserva;
use App\Models\Pagamento;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class PagamentoSeeder extends Seeder
{
    public function run(): void
    {
        // Limpa os pagamentos antigos para não acumular repetidos
        Pagamento::truncate();

        // Pega 6 sócios diferentes para mensalidades
        $socios = Usuario::where('tipo_perfil', TipoPerfil::SOCIO)
            ->whereNotNull('plano_id')
            ->inRandomOrder()
            ->take(6)
            ->get();

        $metodos = MetodoPagamento::cases();
        $statuses = StatusPagamento::cases();

        foreach ($socios as $index => $socio) {
            $status = $index === 0 ? StatusPagamento::PENDENTE : StatusPagamento::PAGO;

            Pagamento::create([
                'usuario_id' => $socio->id,
                'ingresso_reserva_id' => null,
                'plano_id' => $socio->plano_id,
                'origem' => OrigemPagamento::MENSALIDADE->value,
                'metodo_pagamento' => $metodos[$index % count($metodos)]->value,
                'valor' => $socio->plano->valor_mensal ?? 89.90,
                'data_pagamento' => now()->subDays($index + 1),
                'status' => $status->value,
                'numero_nf' => $status === StatusPagamento::PAGO ? 'NF-2026' . str_pad($index + 1, 4, '0', STR_PAD_LEFT) : null,
                'link_nf' => $status === StatusPagamento::PAGO ? 'https://guriscomedy.com/nf/2026' . ($index + 1) : null,
            ]);
        }

        // Pega 6 espectadores diferentes (sem repetir nenhum) para ingressos
        $espectadores = Usuario::where('tipo_perfil', TipoPerfil::ESPECTADOR)
            ->inRandomOrder()
            ->take(6)
            ->get();

        $ingressos = IngressoReserva::take(6)->get();

        foreach ($espectadores as $index => $espectador) {
            $ingresso = $ingressos[$index] ?? null;
            $status = $statuses[$index % count($statuses)];

            Pagamento::create([
                'usuario_id' => $espectador->id,
                'ingresso_reserva_id' => $ingresso?->id,
                'plano_id' => null,
                'origem' => OrigemPagamento::INGRESSO->value,
                'metodo_pagamento' => $metodos[($index + 1) % count($metodos)]->value,
                'valor' => 50.00 + ($index * 10),
                'data_pagamento' => now()->subHours(($index + 1) * 4),
                'status' => $status->value,
                'numero_nf' => $status === StatusPagamento::PAGO ? 'NF-2026' . str_pad($index + 10, 4, '0', STR_PAD_LEFT) : null,
                'link_nf' => $status === StatusPagamento::PAGO ? 'https://guriscomedy.com/nf/2026' . ($index + 10) : null,
            ]);
        }
    }
}
