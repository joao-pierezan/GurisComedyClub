<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'plano_id',
        'nome',
        'data_nascimento',
        'numero_identificacao',
        'endereco',
        'telefone',
        'email',
        'password',
        'tipo_perfil',
        'status_mensalidade',
        'tipo_mensalidade',
        'biometria',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function plano()
    {
        return $this->belongsTo(Plano::class, 'plano_id');
    }

    public function ingressosReservas()
    {
        return $this->hasMany(IngressoReserva::class, 'usuario_id');
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class, 'usuario_id');
    }

    public function acessosPortaria()
    {
        return $this->hasMany(Portaria::class, 'usuario_id');
    }

    public function shows()
    {
        return $this->belongsToMany(Show::class, 'apresentacoes', 'comediante_id', 'show_id');
    }

    public function comentarios()
    {
        return $this->belongsToMany(Comentario::class, 'comentarios_usuarios'); 
    }

}
