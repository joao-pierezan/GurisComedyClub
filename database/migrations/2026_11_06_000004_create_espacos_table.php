<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('espacos', function (Blueprint $table) {
            $table->id();
            $table->string('descricao', 100);
            $table->unsignedInteger('numero');
            $table->string('tipo', 50); // MESA ou CAMAROTE
            $table->unsignedInteger('capacidade');
            $table->timestamps();

            $table->unique(['tipo', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('espacos');
    }
};
