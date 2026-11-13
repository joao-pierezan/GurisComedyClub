<?php

namespace App\Models;

use App\Enums\StatusIngresso;
use App\Enums\TipoEspaco;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    protected function casts(): array
    {
        return [
            'numero' => 'integer',
            'tipo' => TipoEspaco::class,
            'capacidade' => 'integer',
        ];
    }

    public function ingressosReservas(): HasMany
    {
        return $this->hasMany(IngressoReserva::class, 'espaco_id');
    }

    /**
     * Espaços sem reserva ativa no show informado.
     */
    public function scopeDisponiveisParaShow(Builder $query, int $showId): Builder
    {
        return $query->whereDoesntHave('ingressosReservas', function (Builder $reservas) use ($showId) {
            $reservas->where('show_id', $showId)
                ->whereIn('status', array_column(StatusIngresso::ocupamEspaco(), 'value'));
        });
    }

    public function consultarDisponibilidade(int $showId): bool
    {
        return ! $this->ingressosReservas()
            ->where('show_id', $showId)
            ->whereIn('status', array_column(StatusIngresso::ocupamEspaco(), 'value'))
            ->exists();
    }
}
