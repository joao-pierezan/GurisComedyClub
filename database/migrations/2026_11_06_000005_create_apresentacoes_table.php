<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apresentacoes', function (Blueprint $table) {
            $table->foreignId('show_id')->constrained('shows')->cascadeOnDelete();
            $table->foreignId('comediante_id')->constrained('usuarios')->restrictOnDelete();
            $table->timestamps();

            $table->primary(['show_id', 'comediante_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apresentacoes');
    }
};
