<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabela do cardápio do bar (comidas e bebidas vendidas durante os shows)
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 80);            // ex.: Batata frita
            $table->string('categoria', 30);       // Bebida, Comida ou Sobremesa
            $table->decimal('preco', 8, 2);        // preço de venda
            $table->text('descricao');             // descrição do produto
            $table->string('imagem')->nullable();  // caminho da imagem enviada no upload
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
