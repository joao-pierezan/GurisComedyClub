<?php

namespace Database\Factories;

use App\Models\Apresentacao;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApresentacaoFactory extends Factory
{
    protected $model = Apresentacao::class;

    public function definition(): array
    {
        return [
            'show_id' => Show::inRandomOrder()->first()?->id ?? Show::factory(),
            'comediante_id' => Usuario::where('tipo_perfil', 'COMEDIANTE')->inRandomOrder()->first()?->id ?? Usuario::factory(),
        ];
    }
}
