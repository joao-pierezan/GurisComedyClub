<?php

namespace App\Models;

use App\Enums\StatusIngresso;
use App\Enums\TipoEspaco;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Espaco extends Model
{
    use HasFactory;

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
            'numero' => 'integer',
            'capacidade' => 'integer',
        ];
    }

    public function ingressosReservas(): HasMany
    {
        return $this->hasMany(IngressoReserva::class, 'espaco_id');
    }

    /**
     * Implementação do método consultarDisponibilidade(show_id): boolean do diagrama de classes.
     */
    public function consultarDisponibilidade(int $showId, ?int $ignorarIngressoId = null): bool
    {
        return ! $this->ingressosReservas()
            ->where('show_id', $showId)
            ->where('status', '!=', StatusIngresso::CANCELADA->value)
            ->when($ignorarIngressoId !== null, fn ($q) => $q->where('id', '!=', $ignorarIngressoId))
            ->exists();
    }
}
