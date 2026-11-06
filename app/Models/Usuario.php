<?php

namespace App\Models;

use App\Enums\StatusMensalidade;
use App\Enums\TipoPerfil;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    /**
     * tipo_perfil, status_mensalidade, plano_id e biometria ficam de fora de propósito:
     * são definidos apenas por serviços/administração, nunca por dados vindos do formulário
     * (evita escalada de privilégio via mass assignment).
     */
    protected $fillable = [
        'nome',
        'data_nascimento',
        'numero_identificacao',
        'endereco',
        'telefone',
        'email',
        'password',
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
        return $this->belongsTo(Plano::class);
    }

    public function ingressosReservas(): HasMany
    {
        return $this->hasMany(IngressoReserva::class);
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(Pagamento::class);
    }

    public function acessosPortaria(): HasMany
    {
        return $this->hasMany(Portaria::class);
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
