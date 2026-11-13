<?php

namespace App\Models;

use App\Enums\StatusShow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    protected function casts(): array
    {
        return [
            'data_hora' => 'datetime',
            'limite_pessoas' => 'integer',
            'preco_base' => 'decimal:2',
            'status' => StatusShow::class,
        ];
    }

    /**
     * Comediantes (usuários) que se apresentam neste show.
     */
    public function comediantes(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'apresentacoes', 'show_id', 'comediante_id')
            ->withTimestamps();
    }

    public function ingressosReservas(): HasMany
    {
        return $this->hasMany(IngressoReserva::class, 'show_id');
    }

    public function apresentacoes(): HasMany
    {
        return $this->hasMany(Apresentacao::class, 'show_id');
    }
}
