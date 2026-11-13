<?php

namespace Database\Seeders;

use App\Enums\NomePlano;
use App\Enums\StatusIngresso;
use App\Enums\TipoEspaco;
use App\Enums\TipoIngresso;
use App\Enums\TipoPerfil;
use App\Models\Espaco;
use App\Models\IngressoReserva;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class IngressoReservaSeeder extends Seeder
{
    public function run(): void
    {
        $shows = Show::all();
        $usuarios = Usuario::where('tipo_perfil', TipoPerfil::ESPECTADOR)->get();
        $socios = Usuario::where('tipo_perfil', TipoPerfil::SOCIO)->with('plano')->get();

        $mesas = Espaco::where('tipo', TipoEspaco::MESA)->orderBy('numero')->get();
        $camarotes = Espaco::where('tipo', TipoEspaco::CAMAROTE)->orderBy('numero')->get();

        foreach ($shows as $show) {
            $isEncerrado = $show->status->value === 'ENCERRADO';
            $mesaIndex = 0;
            $camaroteIndex = 0;

            // 1. Criar ingressos para sócios
            foreach ($socios as $socio) {
                $isVipPlus = $socio->plano?->nome === NomePlano::VIP_PLUS;
                $espaco = null;

                if ($isVipPlus && isset($camarotes[$camaroteIndex])) {
                    $espaco = $camarotes[$camaroteIndex++];
                    $tipoIngresso = TipoIngresso::VIP_PLUS;
                } elseif (isset($mesas[$mesaIndex])) {
                    $espaco = $mesas[$mesaIndex++];
                    $tipoIngresso = TipoIngresso::VIP;
                } else {
                    $tipoIngresso = TipoIngresso::COMUM;
                }

                $status = $isEncerrado ? StatusIngresso::UTILIZADA : StatusIngresso::CONFIRMADA;

                IngressoReserva::create([
                    'usuario_id' => $socio->id,
                    'show_id' => $show->id,
                    'espaco_id' => $espaco?->id,
                    'tipo_ingresso' => $tipoIngresso,
                    'valor' => $show->preco_base * ($isVipPlus ? 1.5 : 1.2),
                    'qr_code' => (string) Str::uuid(),
                    'status' => $status,
                    'data_reserva' => Carbon::parse($show->data_hora)->subDays(rand(3, 10)),
                    'expira_em' => Carbon::parse($show->data_hora)->addHours(4),
                ]);
            }

            // 2. Criar ingressos para espectadores comuns
            foreach ($usuarios->take(4) as $index => $espectador) {
                $espaco = null;
                if (isset($mesas[$mesaIndex])) {
                    $espaco = $mesas[$mesaIndex++];
                }

                $status = match ($index) {
                    0 => $isEncerrado ? StatusIngresso::UTILIZADA : StatusIngresso::CONFIRMADA,
                    1 => $isEncerrado ? StatusIngresso::UTILIZADA : StatusIngresso::CONFIRMADA,
                    2 => $isEncerrado ? StatusIngresso::CANCELADA : StatusIngresso::EM_NEGOCIACAO,
                    default => StatusIngresso::CANCELADA,
                };

                // Se foi cancelada, não precisa ocupar espaço
                $espacoUsado = $status === StatusIngresso::CANCELADA ? null : $espaco;

                IngressoReserva::create([
                    'usuario_id' => $espectador->id,
                    'show_id' => $show->id,
                    'espaco_id' => $espacoUsado?->id,
                    'tipo_ingresso' => TipoIngresso::COMUM,
                    'valor' => $show->preco_base,
                    'qr_code' => $status !== StatusIngresso::CANCELADA ? (string) Str::uuid() : null,
                    'status' => $status,
                    'data_reserva' => Carbon::parse($show->data_hora)->subDays(rand(1, 5)),
                    'expira_em' => Carbon::parse($show->data_hora)->addHours(4),
                ]);
            }
        }
    }
}
