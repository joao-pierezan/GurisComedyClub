<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Catálogo de apresentações: cada linha é o número de um comediante dentro de um show.
        // Relacionamentos 1:N -> um show tem várias apresentações
        //                     -> um comediante (usuário) tem várias apresentações
        Schema::create('apresentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('show_id')->constrained('shows')->onDelete('cascade');
            $table->foreignId('comediante_id')->constrained('usuarios')->onDelete('cascade');
            $table->string('titulo', 150);           // nome do número / bit
            $table->text('descricao');               // sinopse da apresentação
            $table->integer('duracao_minutos');      // tempo de palco
            $table->string('imagem')->nullable();    // caminho da imagem enviada no upload
            $table->timestamps();

            // O mesmo comediante não pode se apresentar duas vezes no mesmo show
            $table->unique(['show_id', 'comediante_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apresentacoes');
    }
};
