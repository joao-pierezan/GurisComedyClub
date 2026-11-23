<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plano extends Model
{
    use HasFactory;

    protected $table = 'planos';

    // Campos que podem ser preenchidos com Plano::create() e $plano->update()
    protected $fillable = [
        'nome',
        'descricao',
        'valor_mensal',
        'permite_camarote',
        'imagem',
    ];

    protected function casts(): array
    {
        return [
            'valor_mensal' => 'decimal:2',
            'permite_camarote' => 'boolean',
        ];
    }

    // 1:N -> um plano possui vários usuários (sócios)
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'plano_id');
    }

    // 1:N -> um plano possui vários pagamentos de mensalidade
    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class, 'plano_id');
    }
}
