<?php

namespace App\Models;

use App\Enums\MetodoPagamento;
use App\Enums\OrigemPagamento;
use App\Enums\StatusIngresso;
use App\Enums\StatusPagamento;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Pagamento extends Model
{
    use HasFactory;

    protected $table = 'pagamentos';

    protected $fillable = [
        'usuario_id',
        'ingresso_reserva_id',
        'plano_id',
        'origem',
        'metodo_pagamento',
        'valor',
        'data_pagamento',
        'status',
        'numero_nf',
        'link_nf',
    ];

    protected function casts(): array
    {
        return [
            'origem' => OrigemPagamento::class,
            'metodo_pagamento' => MetodoPagamento::class,
            'status' => StatusPagamento::class,
            'valor' => 'decimal:2',
            'data_pagamento' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function ingressoReserva(): BelongsTo
    {
        return $this->belongsTo(IngressoReserva::class, 'ingresso_reserva_id');
    }

    public function plano(): BelongsTo
    {
        return $this->belongsTo(Plano::class, 'plano_id');
    }

    /**
     * Processa o reembolso de um pagamento confirmado e libera reserva vinculada quando aplicável.
     */
    public function processarReembolso(): bool
    {
        if ($this->status !== StatusPagamento::PAGO) {
            return false;
        }

        DB::transaction(function (): void {
            $this->status = StatusPagamento::REEMBOLSADO;
            $this->save();

            if ($this->origem === OrigemPagamento::INGRESSO && $this->ingressoReserva) {
                if ($this->ingressoReserva->status !== StatusIngresso::UTILIZADA) {
                    $this->ingressoReserva->update([
                        'status' => StatusIngresso::CANCELADA,
                        'espaco_id' => null,
                    ]);
                }
            }
        });

        return true;
    }

    /**
     * Gera o relatório consolidado de vendas para o período informado.
     *
     * @return array{
     *     data_inicio: Carbon,
     *     data_fim: Carbon,
     *     pagamentos: Collection<int, Pagamento>,
     *     quantidade_total: int,
     *     quantidade_pagos: int,
     *     total_arrecadado: float,
     *     total_reembolsado: float,
     *     total_pendente: float,
     *     total_recusado: float,
     *     por_origem: array<string, array{label: string, quantidade: int, total: float}>,
     *     por_metodo: array<string, array{label: string, quantidade: int, total: float}>
     * }
     */
    public static function gerarRelatorioVendas(DateTimeInterface|string $dataInicio, DateTimeInterface|string $dataFim): array
    {
        $inicio = Carbon::parse($dataInicio)->startOfDay();
        $fim = Carbon::parse($dataFim)->endOfDay();

        $pagamentos = self::with(['usuario', 'ingressoReserva.show', 'plano'])
            ->whereBetween('data_pagamento', [$inicio, $fim])
            ->orderByDesc('data_pagamento')
            ->orderByDesc('id')
            ->get();

        $pagos = $pagamentos->where('status', StatusPagamento::PAGO);

        $porOrigem = [];
        foreach (OrigemPagamento::cases() as $origem) {
            $grupo = $pagos->where('origem', $origem);
            $porOrigem[$origem->value] = [
                'label' => $origem->label(),
                'quantidade' => $grupo->count(),
                'total' => (float) $grupo->sum('valor'),
            ];
        }

        $porMetodo = [];
        foreach (MetodoPagamento::cases() as $metodo) {
            $grupo = $pagos->where('metodo_pagamento', $metodo);
            $porMetodo[$metodo->value] = [
                'label' => $metodo->label(),
                'quantidade' => $grupo->count(),
                'total' => (float) $grupo->sum('valor'),
            ];
        }

        return [
            'data_inicio' => $inicio,
            'data_fim' => $fim,
            'pagamentos' => $pagamentos,
            'quantidade_total' => $pagamentos->count(),
            'quantidade_pagos' => $pagos->count(),
            'total_arrecadado' => (float) $pagos->sum('valor'),
            'total_reembolsado' => (float) $pagamentos->where('status', StatusPagamento::REEMBOLSADO)->sum('valor'),
            'total_pendente' => (float) $pagamentos->where('status', StatusPagamento::PENDENTE)->sum('valor'),
            'total_recusado' => (float) $pagamentos->where('status', StatusPagamento::RECUSADO)->sum('valor'),
            'por_origem' => $porOrigem,
            'por_metodo' => $porMetodo,
        ];
    }
}
