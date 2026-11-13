<?php

namespace App\Models;

use App\Enums\TipoEspaco;
use Illuminate\Database\Eloquent\Model;

class Espaco extends Model
{
    protected $table = 'espacos';

    protected $fillable = [
        'tipo',
        'numero',
        'descricao',
        'capacidade',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoEspaco::class,
        ];
    }
}
