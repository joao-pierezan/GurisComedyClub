<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portaria extends Model
{
    use HasFactory;

    protected $table = 'portarias';

    protected $fillable = [
        'usuario_id',
        'ingresso_reserva_id',
        'data_hora_acesso',
        'metodo_leitura',
        'local_acesso',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function ingressoReserva()
    {
        return $this->belongsTo(IngressoReserva::class, 'ingresso_reserva_id');
    }
}
