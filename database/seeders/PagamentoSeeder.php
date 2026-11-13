<?php

namespace Database\Seeders;

use App\Enums\MetodoPagamento;
use App\Enums\OrigemPagamento;
use App\Enums\StatusIngresso;
use App\Enums\StatusPagamento;
use App\Enums\TipoPerfil;
use App\Models\IngressoReserva;
use App\Models\Pagamento;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PagamentoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pagamentos de Ingressos/Reservas
        $ingressos = IngressoReserva::all();

        foreach ($ingressos as $ingresso) {
            $metodo = match ($ingresso->id % 4) {
                0 => MetodoPagamento::PIX,
                1 => MetodoPagamento::CARTAO_CREDITO,
                2 => MetodoPagamento::CARTAO_DEBITO,
                default => MetodoPagamento::DINHEIRO,
            };

            $statusPagamento = match ($ingresso->status) {
                StatusIngresso::CONFIRMADA, StatusIngresso::UTILIZADA => StatusPagamento::PAGO,
                StatusIngresso::EM_NEGOCIACAO => StatusPagamento::PENDENTE,
                StatusIngresso::CANCELADA => ($ingresso->id % 2 === 0 ? StatusPagamento::RECUSADO : StatusPagamento::REEMBOLSADO),
            };

            $isPago = $statusPagamento === StatusPagamento::PAGO;
            $dataPagamento = $isPago ? Carbon::parse($ingresso->data_reserva)->addMinutes(10) : null;
            $numeroNf = $isPago ? 'NF-' . str_pad((string) $ingresso->id, 6, '0', STR_PAD_LEFT) : null;
            $linkNf = $isPago ? 'https://nfe.guriscomedy.com/danfe/' . Str::uuid() : null;

            Pagamento::create([
                'usuario_id' => $ingresso->usuario_id,
                'ingresso_reserva_id' => $ingresso->id,
                'plano_id' => null,
                'origem' => OrigemPagamento::INGRESSO,
                'metodo_pagamento' => $metodo,
                'valor' => $ingresso->valor,
                'data_pagamento' => $dataPagamento,
                'status' => $statusPagamento,
                'numero_nf' => $numeroNf,
                'link_nf' => $linkNf,
            ]);
        }

        // 2. Pagamentos de Mensalidade dos Sócios
        $socios = Usuario::where('tipo_perfil', TipoPerfil::SOCIO)->with('plano')->get();

        foreach ($socios as $socio) {
            if (! $socio->plano) {
                continue;
            }

            // Cria 2 meses de mensalidade paga para cada sócio
            for ($mes = 1; $mes <= 2; $mes++) {
                $dataPagamento = Carbon::now()->subMonths($mes)->startOfMonth()->addDays(5);

                Pagamento::create([
                    'usuario_id' => $socio->id,
                    'ingresso_reserva_id' => null,
                    'plano_id' => $socio->plano_id,
                    'origem' => OrigemPagamento::MENSALIDADE,
                    'metodo_pagamento' => MetodoPagamento::CARTAO_CREDITO,
                    'valor' => $socio->plano->valor_mensal,
                    'data_pagamento' => $dataPagamento,
                    'status' => StatusPagamento::PAGO,
                    'numero_nf' => 'MENS-' . str_pad((string) ($socio->id * 100 + $mes), 6, '0', STR_PAD_LEFT),
                    'link_nf' => 'https://nfe.guriscomedy.com/mensalidade/' . Str::uuid(),
                ]);
            }
        }
    }
}
