<?php

namespace App\Models;

use App\Enums\NomePlano;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plano extends Model
{
    use HasFactory;

    protected $table = 'planos';

    protected $fillable = [
        'nome',
        'valor_mensal',
        'permite_camarote',
    ];

    protected function casts(): array
    {
        return [
            'nome' => NomePlano::class,
            'valor_mensal' => 'decimal:2',
            'permite_camarote' => 'boolean',
        ];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'plano_id');
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(Pagamento::class, 'plano_id');
    }
}
