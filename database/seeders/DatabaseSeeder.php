<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PlanoSeeder::class,
            UsuarioSeeder::class,
            EspacoSeeder::class,
            ShowSeeder::class,
            ApresentacaoSeeder::class,
            IngressoReservaSeeder::class,
            PagamentoSeeder::class,
            PortariaSeeder::class,
            ComentarioSeeder::class,
            ProdutoSeeder::class,
        ]);
    }
}
