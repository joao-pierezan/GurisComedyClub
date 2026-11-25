<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apresentacao extends Model
{
    use HasFactory;

    // O Laravel tentaria "apresentacaos", então informamos o nome certo da tabela
    protected $table = 'apresentacoes';

    protected $fillable = [
        'show_id',
        'comediante_id',
        'titulo',
        'descricao',
        'duracao_minutos',
        'imagem',
    ];

    protected function casts(): array
    {
        return [
            'duracao_minutos' => 'integer',
        ];
    }

    // N:1 -> cada apresentação pertence a um show
    public function show()
    {
        return $this->belongsTo(Show::class, 'show_id');
    }

    // N:1 -> cada apresentação pertence a um comediante (que é um usuário)
    public function comediante()
    {
        return $this->belongsTo(Usuario::class, 'comediante_id');
    }
}
