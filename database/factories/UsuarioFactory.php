<?php

namespace Database\Factories;

use App\Enums\StatusMensalidade;
use App\Enums\TipoPerfil;
use App\Models\Plano;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'plano_id' => null,
            'nome' => fake('pt_BR')->name(),
            'data_nascimento' => fake()->date('Y-m-d', '-18 years'),
            'numero_identificacao' => fake('pt_BR')->numerify('###.###.###-##'),
            'endereco' => fake('pt_BR')->streetAddress() . ', ' . fake('pt_BR')->city(),
            'telefone' => fake('pt_BR')->cellphoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('12345678'),
            'tipo_perfil' => TipoPerfil::ESPECTADOR,
            'status_mensalidade' => StatusMensalidade::INATIVO,
            'biometria' => false,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo_perfil' => TipoPerfil::ADMIN,
            'status_mensalidade' => StatusMensalidade::INATIVO,
            'biometria' => true,
        ]);
    }

    public function funcionario(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo_perfil' => TipoPerfil::FUNCIONARIO,
            'status_mensalidade' => StatusMensalidade::INATIVO,
            'biometria' => true,
        ]);
    }

    public function comediante(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo_perfil' => TipoPerfil::COMEDIANTE,
            'status_mensalidade' => StatusMensalidade::INATIVO,
            'biometria' => true,
        ]);
    }

    public function socio(?Plano $plano = null): static
    {
        return $this->state(fn (array $attributes) => [
            'plano_id' => $plano?->id ?? Plano::inRandomOrder()->first()?->id ?? Plano::factory(),
            'tipo_perfil' => TipoPerfil::SOCIO,
            'status_mensalidade' => StatusMensalidade::ATIVO,
            'biometria' => fake()->boolean(60),
        ]);
    }

    public function espectador(): static
    {
        return $this->state(fn (array $attributes) => [
            'plano_id' => null,
            'tipo_perfil' => TipoPerfil::ESPECTADOR,
            'status_mensalidade' => StatusMensalidade::INATIVO,
            'biometria' => false,
        ]);
    }
}
