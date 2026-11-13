<?php

namespace Database\Seeders;

use App\Enums\StatusShow;
use App\Models\Show;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ShowSeeder extends Seeder
{
    public function run(): void
    {
        $shows = [
            [
                'titulo' => 'Afonso Padilha - E Agora?',
                'tipo' => 'Stand Up Solo',
                'data_hora' => Carbon::now()->subDays(5)->setHour(20)->setMinute(30),
                'limite_pessoas' => 120,
                'preco_base' => 50.00,
                'status' => StatusShow::ENCERRADO,
            ],
            [
                'titulo' => 'Thiago Ventura - Modo Efetivo',
                'tipo' => 'Stand Up Solo',
                'data_hora' => Carbon::now()->addDays(2)->setHour(21)->setMinute(00),
                'limite_pessoas' => 150,
                'preco_base' => 60.00,
                'status' => StatusShow::AGENDADO,
            ],
            [
                'titulo' => 'Bruna Louise - Desbocada',
                'tipo' => 'Stand Up Solo',
                'data_hora' => Carbon::now()->addDays(7)->setHour(20)->setMinute(00),
                'limite_pessoas' => 120,
                'preco_base' => 50.00,
                'status' => StatusShow::AGENDADO,
            ],
            [
                'titulo' => 'Noite de Gala dos Guris',
                'tipo' => 'Especial Convidados',
                'data_hora' => Carbon::now()->addDays(14)->setHour(21)->setMinute(30),
                'limite_pessoas' => 150,
                'preco_base' => 70.00,
                'status' => StatusShow::AGENDADO,
            ],
            [
                'titulo' => 'Quinta do Improviso: Batalha de Risos',
                'tipo' => 'Improviso',
                'data_hora' => Carbon::now()->addDays(20)->setHour(19)->setMinute(30),
                'limite_pessoas' => 80,
                'preco_base' => 35.00,
                'status' => StatusShow::AGENDADO,
            ],
            [
                'titulo' => 'Open Mic Guris: Novos Talentos',
                'tipo' => 'Open Mic',
                'data_hora' => Carbon::now()->addDays(25)->setHour(20)->setMinute(00),
                'limite_pessoas' => 90,
                'preco_base' => 25.00,
                'status' => StatusShow::AGENDADO,
            ],
        ];

        foreach ($shows as $s) {
            Show::updateOrCreate(
                ['titulo' => $s['titulo']],
                $s
            );
        }
    }
}
