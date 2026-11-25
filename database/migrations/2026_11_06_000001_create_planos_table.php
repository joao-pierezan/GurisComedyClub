<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabela dos planos de sócio (VIP).
        // Um plano pode ter vários usuários (relacionamento 1:N com "usuarios").
        Schema::create('planos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 50);                          // ex.: VIP, VIP_PLUS
            $table->text('descricao');                           // benefícios (um por linha)
            $table->decimal('valor_mensal', 12, 2);              // preço da mensalidade
            $table->boolean('permite_camarote')->default(false); // dá acesso ao camarote?
            $table->string('imagem')->nullable();                // caminho da imagem enviada no upload
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planos');
    }
};
