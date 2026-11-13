<?php

namespace Database\Seeders;

use App\Enums\LocalAcesso;
use App\Enums\MetodoLeitura;
use App\Enums\StatusIngresso;
use App\Models\Apresentacao;
use App\Models\IngressoReserva;
use App\Models\Portaria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PortariaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Acesso do público para ingressos marcados como UTILIZADA
        $ingressosUtilizados = IngressoReserva::where('status', StatusIngresso::UTILIZADA)
            ->with('show')
            ->get();

        foreach ($ingressosUtilizados as $ingresso) {
            $dataAcesso = $ingresso->show
                ? Carbon::parse($ingresso->show->data_hora)->subMinutes(rand(15, 45))
                : Carbon::now()->subDays(5);

            Portaria::create([
                'usuario_id' => $ingresso->usuario_id,
                'ingresso_reserva_id' => $ingresso->id,
                'data_hora_acesso' => $dataAcesso,
                'metodo_leitura' => MetodoLeitura::QR,
                'local_acesso' => LocalAcesso::PUBLICO,
            ]);
        }

        // 2. Acesso dos comediantes ao camarim nos shows
        $apresentacoes = Apresentacao::with('show')->get();

        foreach ($apresentacoes as $apresentacao) {
            $dataAcesso = $apresentacao->show
                ? Carbon::parse($apresentacao->show->data_hora)->subHours(1)->subMinutes(rand(5, 30))
                : Carbon::now()->subDays(5);

            Portaria::create([
                'usuario_id' => $apresentacao->comediante_id,
                'ingresso_reserva_id' => null,
                'data_hora_acesso' => $dataAcesso,
                'metodo_leitura' => MetodoLeitura::BIOMETRIA,
                'local_acesso' => LocalAcesso::CAMARIM,
            ]);
        }
    }
}
