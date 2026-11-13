<?php

namespace Database\Seeders;

use App\Models\Apresentacao;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class ApresentacaoSeeder extends Seeder
{
    public function run(): void
    {
        $afonso = Usuario::where('email', 'afonso@guriscomedy.com')->first();
        $ventura = Usuario::where('email', 'thiago@guriscomedy.com')->first();
        $bruna = Usuario::where('email', 'bruna@guriscomedy.com')->first();
        $rodrigo = Usuario::where('email', 'rodrigo@guriscomedy.com')->first();
        $defante = Usuario::where('email', 'defante@guriscomedy.com')->first();
        $porchat = Usuario::where('email', 'porchat@guriscomedy.com')->first();

        $showPadilha = Show::where('titulo', 'like', '%Afonso Padilha%')->first();
        $showVentura = Show::where('titulo', 'like', '%Thiago Ventura%')->first();
        $showBruna = Show::where('titulo', 'like', '%Bruna Louise%')->first();
        $showGala = Show::where('titulo', 'like', '%Noite de Gala%')->first();
        $showImproviso = Show::where('titulo', 'like', '%Quinta do Improviso%')->first();
        $showOpenMic = Show::where('titulo', 'like', '%Open Mic%')->first();

        $vinculos = [
            [$showPadilha, [$afonso]],
            [$showVentura, [$ventura]],
            [$showBruna, [$bruna]],
            [$showGala, [$afonso, $ventura, $bruna, $rodrigo, $porchat]],
            [$showImproviso, [$rodrigo, $defante]],
            [$showOpenMic, [$defante]],
        ];

        foreach ($vinculos as [$show, $comediantes]) {
            if (! $show) {
                continue;
            }

            foreach ($comediantes as $c) {
                if ($c) {
                    Apresentacao::firstOrCreate([
                        'show_id' => $show->id,
                        'comediante_id' => $c->id,
                    ]);
                }
            }
        }
    }
}
