<?php

namespace Database\Seeders;

use App\Models\Comentario;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class ComentarioSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = Usuario::all();

        // cria 10 comentários
        Comentario::factory(10)->create()->each(function ($comentario) use ($usuarios) {
            // vincula um usuário aleatório na tabela pivô
            $comentario->usuario()->attach($usuarios->random()->id);
        });
    }
}