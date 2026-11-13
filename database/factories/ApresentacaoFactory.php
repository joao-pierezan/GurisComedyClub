<?php

namespace Database\Factories;

use App\Enums\TipoPerfil;
use App\Models\Apresentacao;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Apresentacao>
 */
class ApresentacaoFactory extends Factory
{
    protected $model = Apresentacao::class;

    public function definition(): array
    {
        return [
            'show_id' => Show::factory(),
            'comediante_id' => Usuario::factory()->state(['tipo_perfil' => TipoPerfil::COMEDIANTE]),
        ];
    }
}
