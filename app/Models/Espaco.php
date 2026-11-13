<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Espaco extends Model
{
    use HasFactory;

    protected $table = 'espacos';

    protected $fillable = [
        'descricao',
        'numero',
        'tipo',
        'capacidade',
    ];

    public function ingressosReservas()
    {
        return $this->hasMany(IngressoReserva::class, 'espaco_id');
    }
}
