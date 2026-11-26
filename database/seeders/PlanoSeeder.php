<?php

namespace Database\Seeders;

use App\Models\Plano;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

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
                'foto' => 'vip.jpg',
            ],
            [
                'nome' => 'VIP_PLUS',
                'valor_mensal' => 99.90,
                'permite_camarote' => true,
                'descricao' => "Todos os benefícios do VIP\nAcesso ao camarote\n1 ingresso cortesia por mês\n20% de desconto no bar",
                'foto' => 'vip_plus.jpg',
            ],
            [
                'nome' => 'VIP_BLACK',
                'valor_mensal' => 149.90,
                'permite_camarote' => true,
                'descricao' => "Todos os benefícios do VIP Plus\nMeet & greet com os comediantes\n2 ingressos cortesia por mês\nOpen bar de refrigerante",
                'foto' => 'vip_black.jpg',
            ],
        ];

        foreach ($planos as $plano) {
            // Copia a foto de database/seeders/imagens/planos para storage/app/public/planos
            $caminho = 'planos/seed-' . $plano['foto'];
            Storage::disk('public')->put($caminho, file_get_contents(database_path('seeders/imagens/planos/' . $plano['foto'])));

            Plano::updateOrCreate(
                ['nome' => $plano['nome']],
                [
                    'valor_mensal' => $plano['valor_mensal'],
                    'permite_camarote' => $plano['permite_camarote'],
                    'descricao' => $plano['descricao'],
                    'imagem' => $caminho,
                ]
            );
        }
    }
}
