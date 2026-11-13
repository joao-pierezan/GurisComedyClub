<?php

namespace Database\Seeders;

use App\Models\Plano;
use Illuminate\Database\Seeder;

class PlanoSeeder extends Seeder
{
    public function run(): void
    {
        Plano::updateOrCreate(
            ['nome' => 'VIP'],
            [
                'valor_mensal' => 49.90,
                'permite_camarote' => false,
            ]
        );

        Plano::updateOrCreate(
            ['nome' => 'VIP_PLUS'],
            [
                'valor_mensal' => 99.90,
                'permite_camarote' => true,
            ]
        );
    }
}