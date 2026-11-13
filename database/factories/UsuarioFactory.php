<?php

namespace Database\Factories;

use App\Models\Usuario;
use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition(): array
    {
        $perfis = ['ESPECTADOR', 'SOCIO', 'COMEDIANTE', 'FUNCIONARIO', 'ADMIN'];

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
}
