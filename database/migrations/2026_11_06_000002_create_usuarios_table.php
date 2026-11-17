<?php

use App\Models\Portaria;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plano_id')->nullable()->constrained('planos')->onDelete('set null');
            $table->string('nome', 150);
            $table->date('data_nascimento');
            $table->string('numero_identificacao', 30);
            $table->string('endereco', 255);
            $table->string('telefone', 40);
            $table->string('email', 150)->unique();
            $table->string('password')->default('$2y$12$e8h1UfC4kYhP40hZiq8zIe6B/Y7h/P1l.qjK2v6B8y1V8z9j.K/W6'); // 12345678
            $table->string('tipo_perfil', 50)->default('ESPECTADOR'); // ESPECTADOR, SOCIO, COMEDIANTE, FUNCIONARIO, ADMIN
            $table->string('status_mensalidade', 40)->default('INATIVO'); // ATIVO, INATIVO
            $table->boolean('biometria')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('usuarios');
    }



};
