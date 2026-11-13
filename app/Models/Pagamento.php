<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function ingressoReserva()
    {
        return $this->belongsTo(IngressoReserva::class, 'ingresso_reserva_id');
    }

    public function plano()
    {
        return $this->belongsTo(Plano::class, 'plano_id');
    }
}
