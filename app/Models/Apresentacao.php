<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apresentacao extends Model
{
    use HasFactory;

    protected $table = 'apresentacoes';

    protected $fillable = [
        'show_id',
        'comediante_id',
    ];

    public function show()
    {
        return $this->belongsTo(Show::class, 'show_id');
    }

    public function comediante()
    {
        return $this->belongsTo(Usuario::class, 'comediante_id');
    }
}
