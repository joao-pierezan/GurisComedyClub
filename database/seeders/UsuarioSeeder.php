<?php

namespace Database\Seeders;

use App\Enums\NomePlano;
use App\Enums\StatusMensalidade;
use App\Enums\TipoPerfil;
use App\Models\Plano;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $planoVip = Plano::where('nome', NomePlano::VIP)->first();
        $planoVipPlus = Plano::where('nome', NomePlano::VIP_PLUS)->first();

        // 1. Administrador fixo para acesso/testes
        Usuario::updateOrCreate(
            ['email' => 'admin@guriscomedy.com'],
            [
                'nome' => 'Administrador Guris',
                'data_nascimento' => '1990-01-01',
                'numero_identificacao' => '111.111.111-11',
                'endereco' => 'Av. Getúlio Vargas, 100 - Centro, Chapecó/SC',
                'telefone' => '(49) 99999-0001',
                'password' => Hash::make('12345678'),
                'tipo_perfil' => TipoPerfil::ADMIN,
                'status_mensalidade' => StatusMensalidade::INATIVO,
                'biometria' => true,
            ]
        );

        // 2. Funcionário da Portaria/Operação
        Usuario::updateOrCreate(
            ['email' => 'funcionario@guriscomedy.com'],
            [
                'nome' => 'Carlos Portaria',
                'data_nascimento' => '1995-05-15',
                'numero_identificacao' => '222.222.222-22',
                'endereco' => 'Rua Fernando Machado, 250 - Chapecó/SC',
                'telefone' => '(49) 99999-0002',
                'password' => Hash::make('12345678'),
                'tipo_perfil' => TipoPerfil::FUNCIONARIO,
                'status_mensalidade' => StatusMensalidade::INATIVO,
                'biometria' => true,
            ]
        );

        // 3. Comediantes convidados
        $comediantes = [
            [
                'nome' => 'Afonso Padilha',
                'email' => 'afonso@guriscomedy.com',
                'cpf' => '333.333.333-31',
                'telefone' => '(41) 98888-0001',
            ],
            [
                'nome' => 'Thiago Ventura',
                'email' => 'thiago@guriscomedy.com',
                'cpf' => '333.333.333-32',
                'telefone' => '(11) 98888-0002',
            ],
            [
                'nome' => 'Bruna Louise',
                'email' => 'bruna@guriscomedy.com',
                'cpf' => '333.333.333-33',
                'telefone' => '(41) 98888-0003',
            ],
            [
                'nome' => 'Rodrigo Marques',
                'email' => 'rodrigo@guriscomedy.com',
                'cpf' => '333.333.333-34',
                'telefone' => '(81) 98888-0004',
            ],
            [
                'nome' => 'Diogo Defante',
                'email' => 'defante@guriscomedy.com',
                'cpf' => '333.333.333-35',
                'telefone' => '(21) 98888-0005',
            ],
            [
                'nome' => 'Fábio Porchat',
                'email' => 'porchat@guriscomedy.com',
                'cpf' => '333.333.333-36',
                'telefone' => '(21) 98888-0006',
            ],
        ];

        foreach ($comediantes as $c) {
            Usuario::updateOrCreate(
                ['email' => $c['email']],
                [
                    'nome' => $c['nome'],
                    'data_nascimento' => '1988-06-10',
                    'numero_identificacao' => $c['cpf'],
                    'endereco' => 'Rua dos Artistas, 77 - São Paulo/SP',
                    'telefone' => $c['telefone'],
                    'password' => Hash::make('12345678'),
                    'tipo_perfil' => TipoPerfil::COMEDIANTE,
                    'status_mensalidade' => StatusMensalidade::INATIVO,
                    'biometria' => true,
                ]
            );
        }

        // 4. Sócios vinculados aos Planos VIP e VIP_PLUS
        if ($planoVip) {
            Usuario::factory()->count(4)->socio($planoVip)->create();
        }
        if ($planoVipPlus) {
            Usuario::factory()->count(3)->socio($planoVipPlus)->create();
        }

        // 5. Espectadores comuns
        Usuario::factory()->count(10)->espectador()->create();
    }
}
