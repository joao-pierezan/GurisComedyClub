<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plano extends Model
{
    use HasFactory;

    protected $table = 'planos';

    protected $fillable = [
        'nome',
        'valor_mensal',
        'permite_camarote',
    ];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'plano_id');
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class, 'plano_id');
    }
}
