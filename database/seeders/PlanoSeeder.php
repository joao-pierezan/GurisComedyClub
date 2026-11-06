<?php

namespace Database\Seeders;

use App\Enums\NomePlano;
use App\Models\Plano;
use Illuminate\Database\Seeder;

class PlanoSeeder extends Seeder
{
    /**
     * Cria os planos apenas se ainda não existirem, sem sobrescrever valores já ajustados.
     * ATENÇÃO: valor_mensal começa em 0.00 (o diagrama não define preços); ajuste depois.
     */
    public function run(): void
    {
        Plano::firstOrCreate(
            ['nome' => NomePlano::VIP->value],
            ['valor_mensal' => 0, 'permite_camarote' => false],
        );

        Plano::firstOrCreate(
            ['nome' => NomePlano::VIP_PLUS->value],
            ['valor_mensal' => 0, 'permite_camarote' => true],
        );
    }
}
