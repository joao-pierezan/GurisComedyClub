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
        // Busca os comediantes e shows criados pelos seeders anteriores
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

        // [show, comediante, título, descrição, duração em minutos]
        $apresentacoes = [
            [$showPadilha, $afonso, 'E Agora? - Show Completo', 'O especial solo inteiro, com histórias de família, casamento e as desventuras da vida adulta.', 75],
            [$showVentura, $ventura, 'Modo Efetivo', 'Ventura fala sobre trabalho, periferia e as regras não escritas do dia a dia.', 70],
            [$showBruna, $bruna, 'Desbocada', 'Sem filtro: relacionamentos, maternidade e tudo que ninguém tem coragem de dizer em voz alta.', 70],
            [$showGala, $afonso, 'Abertura da Gala', 'Afonso recebe o público e aquece a plateia para a noite.', 15],
            [$showGala, $ventura, 'Histórias de Quebrada', 'Um set curto com os melhores causos do bairro.', 15],
            [$showGala, $bruna, 'Mulher no Comando', 'Bruna apresenta material novo sobre a vida a dois.', 15],
            [$showGala, $rodrigo, 'Crônicas do Ônibus', 'Tudo o que pode acontecer em uma viagem de ônibus intermunicipal.', 12],
            [$showGala, $porchat, 'Encerramento com Improviso', 'Porchat fecha a noite improvisando com sugestões da plateia.', 20],
            [$showImproviso, $rodrigo, 'Batalha de Risos - Time Azul', 'Jogos de improviso em equipe com temas sorteados na hora.', 30],
            [$showImproviso, $defante, 'Batalha de Risos - Time Vermelho', 'O time adversário responde aos desafios da plateia.', 30],
            [$showOpenMic, $defante, 'Mestre de Cerimônias', 'Defante apresenta os novos talentos da noite e conduz o microfone aberto.', 20],
        ];

        foreach ($apresentacoes as [$show, $comediante, $titulo, $descricao, $duracao]) {
            // Pula se algum show ou comediante não existir
            if (! $show || ! $comediante) {
                continue;
            }

            Apresentacao::updateOrCreate(
                ['show_id' => $show->id, 'comediante_id' => $comediante->id],
                ['titulo' => $titulo, 'descricao' => $descricao, 'duracao_minutos' => $duracao]
            );
        }
    }
}
