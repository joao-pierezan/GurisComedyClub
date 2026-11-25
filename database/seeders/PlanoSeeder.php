<?php

namespace Database\Seeders;

use App\Models\Plano;
use Illuminate\Database\Seeder;

class PlanoSeeder extends Seeder
{
    public function run(): void
    {
        // ATENÇÃO: os nomes "VIP" e "VIP_PLUS" são usados pelo UsuarioSeeder para ligar os sócios aos planos
        $planos = [
            [
                'nome' => 'VIP',
                'valor_mensal' => 49.90,
                'permite_camarote' => false,
                'descricao' => "Entrada prioritária em todos os shows\n10% de desconto no bar\nReserva de mesa com 48h de antecedência",
            ],
            [
                'nome' => 'VIP_PLUS',
                'valor_mensal' => 99.90,
                'permite_camarote' => true,
                'descricao' => "Todos os benefícios do VIP\nAcesso ao camarote\n1 ingresso cortesia por mês\n20% de desconto no bar",
            ],
            [
                'nome' => 'VIP_BLACK',
                'valor_mensal' => 149.90,
                'permite_camarote' => true,
                'descricao' => "Todos os benefícios do VIP Plus\nMeet & greet com os comediantes\n2 ingressos cortesia por mês\nOpen bar de refrigerante",
            ],
        ];

        foreach ($planos as $plano) {
            Plano::updateOrCreate(['nome' => $plano['nome']], $plano);
        }
    }
}
