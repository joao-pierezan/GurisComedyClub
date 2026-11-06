<?php

namespace App\Models;

use App\Enums\LocalAcesso;
use App\Enums\MetodoLeitura;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portaria extends Model
{
    protected $table = 'portarias';

    protected $fillable = [
        'usuario_id',
        'ingresso_reserva_id',
        'data_hora_acesso',
        'metodo_leitura',
        'local_acesso',
    ];

    protected function casts(): array
    {
        return [
            'data_hora_acesso' => 'datetime',
            'metodo_leitura' => MetodoLeitura::class,
            'local_acesso' => LocalAcesso::class,
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function ingressoReserva(): BelongsTo
    {
        return $this->belongsTo(IngressoReserva::class, 'ingresso_reserva_id');
    }
}
