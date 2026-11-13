<?php

namespace App\Models;

use App\Enums\StatusShow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Show extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'tipo',
        'data_hora',
        'limite_pessoas',
        'preco_base',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'data_hora'      => 'datetime',
            'limite_pessoas' => 'integer',
            'preco_base'     => 'decimal:2',
            'status'         => StatusShow::class,
        ];
    }
}
