<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Apresentacao extends Model
{
    use HasFactory;

    protected $table = 'apresentacoes';

    protected $fillable = [
        'show_id',
        'comediante_id',
    ];

    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class, 'show_id');
    }

    public function comediante(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'comediante_id');
    }
}
