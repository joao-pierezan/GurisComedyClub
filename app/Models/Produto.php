<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produtos';

    // Campos que podem ser preenchidos com Produto::create() e $produto->update()
    protected $fillable = [
        'nome',
        'categoria',
        'preco',
        'descricao',
        'imagem',
    ];
}
