<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingressos_reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->restrictOnDelete();
            $table->foreignId('show_id')->constrained('shows')->restrictOnDelete();
            $table->foreignId('espaco_id')->nullable()->constrained('espacos')->restrictOnDelete();
            $table->string('tipo_ingresso', 20); // COMUM, VIP, VIP_PLUS
            $table->decimal('valor', 12, 2);
            $table->string('qr_code', 255)->nullable()->unique(); // gerado após a confirmação
            $table->string('status', 40)->default('EM_NEGOCIACAO');
            $table->dateTime('data_reserva');
            $table->dateTime('expira_em')->nullable()->index();
            $table->timestamps();

            $table->index(['show_id', 'status']);
        });

        // Impede, no próprio banco, duas reservas ativas do mesmo espaço no mesmo show.
        // A coluna gerada só tem valor quando há espaço e a reserva ainda o ocupa;
        // NULLs não colidem no índice único. Manter a lista de status igual a StatusIngresso::ocupamEspaco().
        if (DB::getDriverName() === 'mysql') {
            DB::statement(<<<'SQL'
                ALTER TABLE ingressos_reservas
                ADD COLUMN espaco_ocupado_chave VARCHAR(50)
                    GENERATED ALWAYS AS (
                        IF(espaco_id IS NOT NULL AND status IN ('EM_NEGOCIACAO', 'CONFIRMADA', 'UTILIZADA'),
                           CONCAT(show_id, '-', espaco_id),
                           NULL)
                    ) VIRTUAL,
                ADD UNIQUE INDEX ingressos_reservas_espaco_ocupado_unique (espaco_ocupado_chave)
            SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ingressos_reservas');
    }
};
