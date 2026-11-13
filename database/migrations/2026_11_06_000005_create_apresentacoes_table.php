<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apresentacoes', function (Blueprint $table) {
            $table->foreignId('show_id')->constrained('shows')->onDelete('cascade');
            $table->foreignId('comediante_id')->constrained('usuarios')->onDelete('cascade');
            $table->primary(['show_id', 'comediante_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apresentacoes');
    }
};
