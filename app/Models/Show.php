<?php

namespace App\Models;

use App\Enums\StatusShow;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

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

    public function apresentacoes(): HasMany
    {
        return $this->hasMany(Apresentacao::class, 'show_id');
    }

    public function comediantes(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'apresentacoes', 'show_id', 'comediante_id')
            ->withPivot(['id', 'titulo', 'descricao', 'duracao_minutos', 'imagem'])
            ->withTimestamps();
    }

    public function ingressosReservas(): HasMany
    {
        return $this->hasMany(IngressoReserva::class, 'show_id');
    }

    /**
     * Atualiza a data/hora do show e sincroniza os comediantes escalados via apresentações.
     *
     * @param  array<int, int|string>  $comedianteIds
     */
    public function editarComedianteEData(DateTimeInterface|string $dataHora, array $comedianteIds = []): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $comedianteIds))));

        DB::transaction(function () use ($dataHora, $ids): void {
            $this->data_hora = $dataHora;
            $this->save();

            $this->apresentacoes()
                ->when(! empty($ids), fn ($query) => $query->whereNotIn('comediante_id', $ids))
                ->delete();

            foreach ($ids as $comedianteId) {
                Apresentacao::firstOrCreate(
                    [
                        'show_id' => $this->id,
                        'comediante_id' => $comedianteId,
                    ],
                    [
                        'titulo' => $this->titulo,
                        'descricao' => "Apresentação no show {$this->titulo}.",
                        'duracao_minutos' => 60,
                    ]
                );
            }
        });
    }
}
