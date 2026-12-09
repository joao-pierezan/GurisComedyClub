<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comentario extends Model
{
    use HasFactory;
    protected $table = 'comentarios';
    protected $fillable = ['usuario', 'nota', 'texto'];

    public function usuario()
    {
        return $this->belongsToMany(Usuario::class, 'comentarios_usuarios', 'comentario_id', 'usuario_id'); 
    }

    
}
