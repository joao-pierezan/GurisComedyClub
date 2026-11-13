<?php

namespace App\Models;

use App\Enums\MetodoPagamento;
use App\Enums\OrigemPagamento;
use App\Enums\StatusPagamento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
            'valor' => 'decimal:2',
            'data_pagamento' => 'datetime',
            'status' => StatusPagamento::class,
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
}
