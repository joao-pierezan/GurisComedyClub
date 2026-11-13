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
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('ingresso_reserva_id')->nullable()->constrained('ingressos_reservas')->onDelete('set null');
            $table->foreignId('plano_id')->nullable()->constrained('planos')->onDelete('set null');
            $table->string('origem', 50); // INGRESSO ou MENSALIDADE
            $table->string('metodo_pagamento', 50); // PIX, CARTAO_CREDITO, CARTAO_DEBITO, DINHEIRO
            $table->decimal('valor', 12, 2);
            $table->dateTime('data_pagamento')->nullable();
            $table->string('status', 50); // PENDENTE, PAGO, RECUSADO, REEMBOLSADO
            $table->string('numero_nf', 50)->nullable();
            $table->string('link_nf', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagamentos');
    }
};
