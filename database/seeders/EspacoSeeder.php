<?php

namespace Database\Seeders;

use App\Enums\TipoEspaco;
use App\Models\Espaco;
use Illuminate\Database\Seeder;

class EspacoSeeder extends Seeder
{
    public function run(): void
    {
        $espacos = [
            // Mesas #1 a #15 (Humoristas de Stand-up)
            ['tipo' => TipoEspaco::MESA, 'numero' => 1, 'capacidade' => 4, 'descricao' => 'Mesa Afonso Padilha'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 2, 'capacidade' => 4, 'descricao' => 'Mesa Thiago Ventura'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 3, 'capacidade' => 4, 'descricao' => 'Mesa Rodrigo Marques'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 4, 'capacidade' => 4, 'descricao' => 'Mesa Bruna Louise'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 5, 'capacidade' => 2, 'descricao' => 'Mesa Dihh Lopes'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 6, 'capacidade' => 2, 'descricao' => 'Mesa Márcio Donato'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 7, 'capacidade' => 4, 'descricao' => 'Mesa Fábio Rabin'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 8, 'capacidade' => 4, 'descricao' => 'Mesa Maurício Meirelles'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 9, 'capacidade' => 4, 'descricao' => 'Mesa Danilo Gentili'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 10, 'capacidade' => 4, 'descricao' => 'Mesa Rafinha Bastos'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 11, 'capacidade' => 4, 'descricao' => 'Mesa Murilo Couto'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 12, 'capacidade' => 4, 'descricao' => 'Mesa Léo Lins'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 13, 'capacidade' => 6, 'descricao' => 'Mesa Igor Guimarães'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 14, 'capacidade' => 6, 'descricao' => 'Mesa Rafael Portugal'],
            ['tipo' => TipoEspaco::MESA, 'numero' => 15, 'capacidade' => 6, 'descricao' => 'Mesa Whindersson Nunes'],

            // Camarotes #1 a #4 (Lendas da Comédia)
            ['tipo' => TipoEspaco::CAMAROTE, 'numero' => 1, 'capacidade' => 8, 'descricao' => 'Camarote Chico Anysio'],
            ['tipo' => TipoEspaco::CAMAROTE, 'numero' => 2, 'capacidade' => 8, 'descricao' => 'Camarote Jô Soares'],
            ['tipo' => TipoEspaco::CAMAROTE, 'numero' => 3, 'capacidade' => 6, 'descricao' => 'Camarote Mussum'],
            ['tipo' => TipoEspaco::CAMAROTE, 'numero' => 4, 'capacidade' => 6, 'descricao' => 'Camarote Paulo Gustavo'],
        ];

        foreach ($espacos as $espaco) {
            Espaco::updateOrCreate(
                ['tipo' => $espaco['tipo'], 'numero' => $espaco['numero']],
                $espaco
            );
        }
    }
}
