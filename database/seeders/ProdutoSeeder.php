<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        // Produtos iniciais do cardápio
        $produtos = [
            ['nome' => 'Chopp Pilsen 500ml', 'categoria' => 'Bebida', 'preco' => 16.90, 'descricao' => 'Chopp gelado da casa.', 'foto' => 'chopp.jpg'],
            ['nome' => 'Refrigerante lata', 'categoria' => 'Bebida', 'preco' => 7.00, 'descricao' => 'Coca-Cola, Guaraná ou Sprite.', 'foto' => 'refrigerante.jpg'],
            ['nome' => 'Batata frita', 'categoria' => 'Comida', 'preco' => 29.90, 'descricao' => 'Porção de 400g com cheddar e bacon.', 'foto' => 'batata.jpg'],
            ['nome' => 'Pastel de carne', 'categoria' => 'Comida', 'preco' => 24.90, 'descricao' => 'Porção com 6 pastéis.', 'foto' => 'pastel.jpg'],
            ['nome' => 'Brownie', 'categoria' => 'Sobremesa', 'preco' => 14.90, 'descricao' => 'Brownie de chocolate com sorvete.', 'foto' => 'brownie.jpg'],
        ];

        foreach ($produtos as $produto) {
            // Copia a foto de database/seeders/imagens/produtos para storage/app/public/produtos
            $caminho = 'produtos/seed-' . $produto['foto'];
            Storage::disk('public')->put($caminho, file_get_contents(database_path('seeders/imagens/produtos/' . $produto['foto'])));

            Produto::updateOrCreate(
                ['nome' => $produto['nome']],
                [
                    'categoria' => $produto['categoria'],
                    'preco' => $produto['preco'],
                    'descricao' => $produto['descricao'],
                    'imagem' => $caminho,
                ]
            );
        }
    }
}
