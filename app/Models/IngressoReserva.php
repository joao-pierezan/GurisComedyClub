<?php

namespace App\Models;

use App\Enums\StatusIngresso;
use App\Enums\TipoIngresso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IngressoReserva extends Model
{
    protected $table = 'ingressos_reservas';

    /**
     * Criar/atualizar sempre a partir de dados validados (Form Request) e pelo serviço de
     * ingressos; nunca com $request->all().
     */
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
            'tipo_ingresso' => TipoIngresso::class,
            'valor' => 'decimal:2',
            'status' => StatusIngresso::class,
            'data_reserva' => 'datetime',
            'expira_em' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class);
    }

    public function espaco(): BelongsTo
    {
        return $this->belongsTo(Espaco::class);
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(Pagamento::class, 'ingresso_reserva_id');
    }

    public function acessosPortaria(): HasMany
    {
        return $this->hasMany(Portaria::class, 'ingresso_reserva_id');
    }
}
