<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Show extends Model
{
    use HasFactory;

    protected $table = 'shows';

    protected $fillable = [
        'titulo',
        'tipo',
        'data_hora',
        'limite_pessoas',
        'preco_base',
        'status',
    ];

    public function comediantes()
    {
        return $this->belongsToMany(Usuario::class, 'apresentacoes', 'show_id', 'comediante_id');
    }

    public function ingressosReservas()
    {
        return $this->hasMany(IngressoReserva::class, 'show_id');
    }
}
