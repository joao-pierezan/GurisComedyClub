<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Periodicidade da cobrança do plano: MENSAL, TRIMESTRAL, SEMESTRAL, ANUAL
            $table->string('tipo_mensalidade', 20)->default('MENSAL')->after('status_mensalidade');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn('tipo_mensalidade');
        });
    }
};
