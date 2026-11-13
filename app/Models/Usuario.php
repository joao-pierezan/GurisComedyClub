<?php

namespace App\Models;

use App\Enums\StatusMensalidade;
use App\Enums\TipoPerfil;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
        'email_verified_at',
        'password',
        'tipo_perfil',
        'status_mensalidade',
        'biometria',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tipo_perfil' => TipoPerfil::class,
            'status_mensalidade' => StatusMensalidade::class,
            'biometria' => 'boolean',
        ];
    }

    public function plano(): BelongsTo
    {
        return $this->belongsTo(Plano::class, 'plano_id');
    }

    public function ingressosReservas(): HasMany
    {
        return $this->hasMany(IngressoReserva::class, 'usuario_id');
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(Pagamento::class, 'usuario_id');
    }

    public function acessosPortaria(): HasMany
    {
        return $this->hasMany(Portaria::class, 'usuario_id');
    }

    /**
     * Shows em que o usuário (perfil COMEDIANTE) se apresenta.
     */
    public function apresentacoes(): BelongsToMany
    {
        return $this->belongsToMany(Show::class, 'apresentacoes', 'comediante_id', 'show_id')
            ->withTimestamps();
    }
}
