<?php

namespace Database\Seeders;

use App\Enums\TipoEspaco;
use App\Models\Espaco;
use Illuminate\Database\Seeder;

class EspacoSeeder extends Seeder
{
    public function run(): void
    {
        // 15 Mesas no salão principal
        for ($i = 1; $i <= 15; $i++) {
            $capacidade = $i <= 5 ? 2 : ($i <= 12 ? 4 : 6);
            Espaco::updateOrCreate(
                [
                    'tipo' => TipoEspaco::MESA,
                    'numero' => $i,
                ],
                [
                    'descricao' => "Mesa {$i} - Salão Principal",
                    'capacidade' => $capacidade,
                ]
            );
        }

        // 4 Camarotes VIP no mezanino
        for ($i = 1; $i <= 4; $i++) {
            Espaco::updateOrCreate(
                [
                    'tipo' => TipoEspaco::CAMAROTE,
                    'numero' => $i,
                ],
                [
                    'descricao' => "Camarote {$i} - Mezanino VIP",
                    'capacidade' => 8,
                ]
            );
        }
    }
}
