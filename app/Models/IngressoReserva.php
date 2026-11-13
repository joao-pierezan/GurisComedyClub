<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IngressoReserva extends Model
{
    use HasFactory;

    protected $table = 'ingressos_reservas';

    protected $fillable = [
        'usuario_id',
        'show_id',
        'espaco_id',
        'tipo_ingresso',
        'valor',
        'qr_code',
        'status',
        'data_reserva',
        'expira_em',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function show()
    {
        return $this->belongsTo(Show::class, 'show_id');
    }

    public function espaco()
    {
        return $this->belongsTo(Espaco::class, 'espaco_id');
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class, 'ingresso_reserva_id');
    }

    public function acessosPortaria()
    {
        return $this->hasMany(Portaria::class, 'ingresso_reserva_id');
    }
}
