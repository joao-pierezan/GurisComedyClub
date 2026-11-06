<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portarias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->restrictOnDelete();
            $table->foreignId('ingresso_reserva_id')->nullable()->constrained('ingressos_reservas')->restrictOnDelete();
            $table->dateTime('data_hora_acesso')->index();
            $table->string('metodo_leitura', 50); // QR ou BIOMETRIA
            $table->string('local_acesso', 50);   // PUBLICO ou CAMARIM
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portarias');
    }
};
