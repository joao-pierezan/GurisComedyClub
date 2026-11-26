<?php

namespace App\Models;

use App\Enums\StatusIngresso;
use App\Enums\TipoEspaco;
use App\Enums\TipoIngresso;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class IngressoReserva extends Model
{
    use HasFactory;

    protected $table = 'ingressos_reservas';

    protected $fillable = [
        'usuario_id',
        'show_id',
        'espaco_id',
        'tipo_ingresso',
        'valor',
        'qr_code',
        'status',
        'data_reserva',
        'expira_em',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusIngresso::class,
            'tipo_ingresso' => TipoIngresso::class,
            'valor' => 'decimal:2',
            'data_reserva' => 'datetime',
            'expira_em' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class, 'show_id');
    }

    public function espaco(): BelongsTo
    {
        return $this->belongsTo(Espaco::class, 'espaco_id');
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(Pagamento::class, 'ingresso_reserva_id');
    }

    public function acessosPortaria(): HasMany
    {
        return $this->hasMany(Portaria::class, 'ingresso_reserva_id');
    }

    /**
     * Gera ou recupera o código QR único do ingresso.
     */
    public function gerarIngresso(): string
    {
        if (empty($this->qr_code)) {
            $this->qr_code = (string) Str::uuid();
            if ($this->exists) {
                $this->save();
            }
        }

        return $this->qr_code;
    }

    /**
     * Compra/cria um ingresso comum ou personalizado respeitando regras de lotação e espaço.
     *
     * @param  array<string, mixed>  $dados
     */
    public static function comprarIngresso(array $dados): self
    {
        $status = $dados['status'] instanceof StatusIngresso
            ? $dados['status']
            : StatusIngresso::from((string) ($dados['status'] ?? StatusIngresso::EM_NEGOCIACAO->value));

        $tipo = $dados['tipo_ingresso'] instanceof TipoIngresso
            ? $dados['tipo_ingresso']
            : TipoIngresso::from((string) ($dados['tipo_ingresso'] ?? TipoIngresso::COMUM->value));

        $show = Show::findOrFail($dados['show_id']);

        if ($status !== StatusIngresso::CANCELADA) {
            $ocupados = self::where('show_id', $show->id)
                ->where('status', '!=', StatusIngresso::CANCELADA->value)
                ->count();

            if ($ocupados >= $show->limite_pessoas) {
                throw new InvalidArgumentException('Este show atingiu o limite máximo de pessoas.');
            }
        }

        $espacoId = ! empty($dados['espaco_id']) && $status !== StatusIngresso::CANCELADA
            ? (int) $dados['espaco_id']
            : null;

        if ($espacoId !== null) {
            $espaco = Espaco::findOrFail($espacoId);
            if ($espaco->tipo === TipoEspaco::CAMAROTE && $tipo !== TipoIngresso::VIP_PLUS) {
                throw new InvalidArgumentException('Camarotes são exclusivos para ingressos VIP Plus.');
            }
            if (! $espaco->consultarDisponibilidade($show->id)) {
                throw new InvalidArgumentException('O espaço selecionado já está reservado para este show.');
            }
        }

        $qrCode = $dados['qr_code'] ?? null;
        if (empty($qrCode) && $status !== StatusIngresso::CANCELADA) {
            $qrCode = (string) Str::uuid();
        }

        return self::create([
            'usuario_id' => $dados['usuario_id'],
            'show_id' => $show->id,
            'espaco_id' => $espacoId,
            'tipo_ingresso' => $tipo,
            'valor' => $dados['valor'] ?? $show->preco_base,
            'qr_code' => $qrCode,
            'status' => $status,
            'data_reserva' => $dados['data_reserva'] ?? now(),
            'expira_em' => $dados['expira_em'] ?? ($status === StatusIngresso::EM_NEGOCIACAO ? now()->addMinutes(30) : null),
        ]);
    }

    /**
     * Emite ingresso garantido pela mensalidade de sócio (VIP ou VIP_PLUS).
     */
    public static function emitirIngressoVIP(Usuario $usuario, Show $show, ?Espaco $espaco = null): self
    {
        $usuario->loadMissing('plano');

        if (! $usuario->plano || strtoupper((string) $usuario->status_mensalidade) !== 'ATIVO') {
            throw new InvalidArgumentException('O usuário precisa possuir um plano com mensalidade ATIVA para emitir ingresso VIP.');
        }

        $permiteCamarote = (bool) $usuario->plano->permite_camarote;
        $tipoIngresso = $permiteCamarote ? TipoIngresso::VIP_PLUS : TipoIngresso::VIP;

        $ocupados = self::where('show_id', $show->id)
            ->where('status', '!=', StatusIngresso::CANCELADA->value)
            ->count();

        if ($ocupados >= $show->limite_pessoas) {
            throw new InvalidArgumentException('Este show atingiu o limite máximo de pessoas.');
        }

        $espacoSelecionado = null;
        if ($espaco !== null) {
            if ($espaco->tipo === TipoEspaco::CAMAROTE && ! $permiteCamarote) {
                throw new InvalidArgumentException('O plano do sócio não permite reserva de camarote.');
            }
            if ($espaco->consultarDisponibilidade($show->id)) {
                $espacoSelecionado = $espaco;
            }
        } else {
            $tiposPermitidos = $permiteCamarote
                ? [TipoEspaco::CAMAROTE->value, TipoEspaco::MESA->value]
                : [TipoEspaco::MESA->value];

            $candidatos = Espaco::whereIn('tipo', $tiposPermitidos)
                ->orderByRaw("CASE WHEN tipo = 'CAMAROTE' THEN 0 ELSE 1 END")
                ->orderBy('numero')
                ->get();

            foreach ($candidatos as $candidato) {
                if ($candidato->consultarDisponibilidade($show->id)) {
                    $espacoSelecionado = $candidato;
                    break;
                }
            }
        }

        return self::create([
            'usuario_id' => $usuario->id,
            'show_id' => $show->id,
            'espaco_id' => $espacoSelecionado?->id,
            'tipo_ingresso' => $tipoIngresso,
            'valor' => 0.00,
            'qr_code' => (string) Str::uuid(),
            'status' => StatusIngresso::CONFIRMADA,
            'data_reserva' => now(),
            'expira_em' => Carbon::parse($show->data_hora)->addHours(4),
        ]);
    }

    /**
     * Reserva ou remove a reserva de mesa/camarote vinculada ao ingresso.
     */
    public function reservarMesa(?Espaco $espaco): bool
    {
        if ($this->status === StatusIngresso::CANCELADA || $this->status === StatusIngresso::UTILIZADA) {
            return false;
        }

        if ($espaco === null) {
            $this->espaco_id = null;

            return $this->save();
        }

        if ($espaco->tipo === TipoEspaco::CAMAROTE && $this->tipo_ingresso !== TipoIngresso::VIP_PLUS) {
            throw new InvalidArgumentException('Camarotes são exclusivos para ingressos VIP Plus.');
        }

        if (! $espaco->consultarDisponibilidade($this->show_id, $this->id)) {
            throw new InvalidArgumentException('O espaço selecionado já está reservado para este show.');
        }

        $this->espaco_id = $espaco->id;

        return $this->save();
    }

    /**
     * Cancela o ingresso (quando sem novo show/espaço) ou troca o show/espaço do ingresso.
     */
    public function cancelarTrocar(?int $novoShowId = null, ?int $novoEspacoId = null): bool
    {
        if ($this->status === StatusIngresso::UTILIZADA || $this->status === StatusIngresso::CANCELADA) {
            return false;
        }

        if ($novoShowId === null && $novoEspacoId === null) {
            $this->status = StatusIngresso::CANCELADA;
            $this->espaco_id = null;

            return $this->save();
        }

        return DB::transaction(function () use ($novoShowId, $novoEspacoId): bool {
            $targetShowId = $novoShowId ?? $this->show_id;

            if ($novoShowId !== null && $novoShowId !== $this->show_id) {
                $novoShow = Show::findOrFail($novoShowId);
                $ocupados = self::where('show_id', $novoShow->id)
                    ->where('status', '!=', StatusIngresso::CANCELADA->value)
                    ->count();

                if ($ocupados >= $novoShow->limite_pessoas) {
                    throw new InvalidArgumentException('O novo show selecionado atingiu a lotação máxima.');
                }

                $this->show_id = $novoShow->id;
                if ($novoEspacoId === null) {
                    $this->espaco_id = null;
                }
            }

            if ($novoEspacoId !== null) {
                $espaco = Espaco::findOrFail($novoEspacoId);
                if ($espaco->tipo === TipoEspaco::CAMAROTE && $this->tipo_ingresso !== TipoIngresso::VIP_PLUS) {
                    throw new InvalidArgumentException('Camarotes são exclusivos para ingressos VIP Plus.');
                }
                if (! $espaco->consultarDisponibilidade($targetShowId, $this->id)) {
                    throw new InvalidArgumentException('O espaço selecionado não está disponível para este show.');
                }
                $this->espaco_id = $espaco->id;
            }

            return $this->save();
        });
    }

    /**
     * Calcula a proporção de ingressos VIP (VIP + VIP_PLUS) no período informado.
     *
     * @return array{
     *     data_inicio: Carbon,
     *     data_fim: Carbon,
     *     total: int,
     *     vip: int,
     *     vip_simples: int,
     *     vip_plus: int,
     *     comum: int,
     *     percentual_vip: float
     * }
     */
    public static function calcularProporcaoVIP(DateTimeInterface|string $dataInicio, DateTimeInterface|string $dataFim): array
    {
        $inicio = Carbon::parse($dataInicio)->startOfDay();
        $fim = Carbon::parse($dataFim)->endOfDay();

        $ingressos = self::whereBetween('data_reserva', [$inicio, $fim])
            ->where('status', '!=', StatusIngresso::CANCELADA->value)
            ->get();

        $total = $ingressos->count();
        $vipSimples = $ingressos->where('tipo_ingresso', TipoIngresso::VIP)->count();
        $vipPlus = $ingressos->where('tipo_ingresso', TipoIngresso::VIP_PLUS)->count();
        $comum = $ingressos->where('tipo_ingresso', TipoIngresso::COMUM)->count();
        $vip = $vipSimples + $vipPlus;

        return [
            'data_inicio' => $inicio,
            'data_fim' => $fim,
            'total' => $total,
            'vip' => $vip,
            'vip_simples' => $vipSimples,
            'vip_plus' => $vipPlus,
            'comum' => $comum,
            'percentual_vip' => $total > 0 ? round(($vip / $total) * 100, 2) : 0.0,
        ];
    }

    /**
     * Calcula a média de ingressos por show para um comediante.
     *
     * @return array{
     *     comediante: Usuario,
     *     total_shows: int,
     *     total_ingressos: int,
     *     media_ingressos_por_show: float,
     *     faturamento_total: float
     * }
     */
    public static function calcularMediaComediante(int $comedianteId): array
    {
        $comediante = Usuario::findOrFail($comedianteId);
        $showIds = Apresentacao::where('comediante_id', $comedianteId)
            ->distinct()
            ->pluck('show_id');

        $totalShows = $showIds->count();
        $ingressos = self::whereIn('show_id', $showIds)
            ->where('status', '!=', StatusIngresso::CANCELADA->value)
            ->get();

        $totalIngressos = $ingressos->count();

        return [
            'comediante' => $comediante,
            'total_shows' => $totalShows,
            'total_ingressos' => $totalIngressos,
            'media_ingressos_por_show' => $totalShows > 0 ? round($totalIngressos / $totalShows, 2) : 0.0,
            'faturamento_total' => (float) $ingressos->sum('valor'),
        ];
    }

    /**
     * Gera a lista de convidados (ingressos ativos) de um show específico.
     *
     * @return Collection<int, IngressoReserva>
     */
    public static function gerarListaConvidados(int $showId): Collection
    {
        return self::with(['usuario', 'espaco'])
            ->where('show_id', $showId)
            ->where('status', '!=', StatusIngresso::CANCELADA->value)
            ->orderByRaw("CASE tipo_ingresso WHEN 'vip_plus' THEN 0 WHEN 'vip' THEN 1 ELSE 2 END")
            ->orderBy('id')
            ->get();
    }
}
