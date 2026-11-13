<?php

namespace Database\Factories;

use App\Models\Usuario;
use App\Models\Plano;
use App\Enums\TipoPerfil;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition(): array
    {
        $perfis = [
            TipoPerfil::ESPECTADOR->value,
            TipoPerfil::SOCIO->value,
            TipoPerfil::COMEDIANTE->value,
            TipoPerfil::FUNCIONARIO->value,
            TipoPerfil::ADMIN->value,
        ];

        return [
            'plano_id' => Plano::inRandomOrder()->first()?->id,
            'nome' => fake()->name(),
            'data_nascimento' => fake()->date('Y-m-d', '-18 years'),
            'numero_identificacao' => fake()->numerify('###.###.###-##'),
            'endereco' => fake()->streetAddress() . ', ' . fake()->city(),
            'telefone' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('12345678'),
            'tipo_perfil' => fake()->randomElement($perfis),
            'status_mensalidade' => fake()->randomElement(['ATIVO', 'INATIVO']),
            'biometria' => fake()->boolean(),
        ];
    }

    /**
     * Define a state for a Socio (member) linked to a given Plano.
     */
    public function socio(Plano $plano)
    {
        return $this->state(fn (array $attributes) => [
            'tipo_perfil' => TipoPerfil::SOCIO->value,
            'plano_id' => $plano->id,
        ]);
    }

    /**
     * Define a state for an Espectador (viewer) without a plano.
     */
    public function espectador()
    {
        return $this->state(fn (array $attributes) => [
            'tipo_perfil' => TipoPerfil::ESPECTADOR->value,
            'plano_id' => null,
        ]);
    }
}
?>