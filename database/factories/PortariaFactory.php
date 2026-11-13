<?php

namespace Database\Factories;

use App\Enums\LocalAcesso;
use App\Enums\MetodoLeitura;
use App\Models\IngressoReserva;
use App\Models\Portaria;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Portaria>
 */
class PortariaFactory extends Factory
{
    protected $model = Portaria::class;

    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'ingresso_reserva_id' => null,
            'data_hora_acesso' => fake()->dateTimeBetween('-1 month', 'now'),
            'metodo_leitura' => fake()->randomElement(MetodoLeitura::cases()),
            'local_acesso' => fake()->randomElement(LocalAcesso::cases()),
        ];
    }

    public function publicoComIngresso(?IngressoReserva $ingresso = null): static
    {
        return $this->state(function (array $attributes) use ($ingresso) {
            $item = $ingresso ?? IngressoReserva::factory()->utilizada()->create();
            return [
                'usuario_id' => $item->usuario_id,
                'ingresso_reserva_id' => $item->id,
                'metodo_leitura' => MetodoLeitura::QR,
                'local_acesso' => LocalAcesso::PUBLICO,
                'data_hora_acesso' => now(),
            ];
        });
    }

    public function camarimComediante(?Usuario $comediante = null): static
    {
        return $this->state(function (array $attributes) use ($comediante) {
            $user = $comediante ?? Usuario::factory()->comediante()->create();
            return [
                'usuario_id' => $user->id,
                'ingresso_reserva_id' => null,
                'metodo_leitura' => MetodoLeitura::BIOMETRIA,
                'local_acesso' => LocalAcesso::CAMARIM,
                'data_hora_acesso' => now(),
            ];
        });
    }
}
