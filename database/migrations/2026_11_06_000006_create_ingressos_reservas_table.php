<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingressos_reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('show_id')->constrained('shows')->onDelete('cascade');
            $table->foreignId('espaco_id')->nullable()->constrained('espacos')->onDelete('set null');
            $table->string('tipo_ingresso', 20); // COMUM, VIP, VIP_PLUS
            $table->decimal('valor', 12, 2);
            $table->string('qr_code', 255)->nullable();
            $table->string('status', 40)->default('EM_NEGOCIACAO'); // EM_NEGOCIACAO, CONFIRMADA, CANCELADA, UTILIZADA
            $table->dateTime('data_reserva');
            $table->dateTime('expira_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingressos_reservas');
    }
};
