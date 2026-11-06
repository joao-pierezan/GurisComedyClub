<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->restrictOnDelete();
            $table->foreignId('ingresso_reserva_id')->nullable()->constrained('ingressos_reservas')->restrictOnDelete();
            $table->foreignId('plano_id')->nullable()->constrained('planos')->restrictOnDelete();
            $table->string('origem', 50); // INGRESSO ou MENSALIDADE
            $table->string('metodo_pagamento', 50);
            $table->decimal('valor', 12, 2);
            $table->dateTime('data_pagamento')->nullable()->index(); // nulo enquanto pendente
            $table->string('status', 50)->index();
            $table->string('numero_nf', 50)->nullable();
            $table->string('link_nf', 255)->nullable();
            $table->timestamps();

            $table->index('origem');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagamentos');
    }
};
