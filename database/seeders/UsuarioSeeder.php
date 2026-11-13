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
            ['nome' => 'Afonso Padilha', 'email' => 'afonso@guriscomedy.com', 'cpf' => '333.333.333-31', 'telefone' => '(41) 98888-0001'],
            ['nome' => 'Thiago Ventura', 'email' => 'thiago@guriscomedy.com', 'cpf' => '333.333.333-32', 'telefone' => '(11) 98888-0002'],
            ['nome' => 'Bruna Louise', 'email' => 'bruna@guriscomedy.com', 'cpf' => '333.333.333-33', 'telefone' => '(41) 98888-0003'],
            ['nome' => 'Rodrigo Marques', 'email' => 'rodrigo@guriscomedy.com', 'cpf' => '333.333.333-34', 'telefone' => '(81) 98888-0004'],
            ['nome' => 'Diogo Defante', 'email' => 'defante@guriscomedy.com', 'cpf' => '333.333.333-35', 'telefone' => '(21) 98888-0005'],
            ['nome' => 'Fábio Porchat', 'email' => 'porchat@guriscomedy.com', 'cpf' => '333.333.333-36', 'telefone' => '(21) 98888-0006'],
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

        // 4. Sócios (12 Memes Brasileiros)
        $sociosMemes = [
            ['nome' => 'Jailson Mendes (Pai de Família)', 'email' => 'jailson.suco@meme.com.br', 'cpf' => '444.444.444-01', 'plano' => $planoVipPlus],
            ['nome' => 'Nazaré Tedesco', 'email' => 'nazare.calculos@meme.com.br', 'cpf' => '444.444.444-02', 'plano' => $planoVipPlus],
            ['nome' => 'Ednaldo Pereira', 'email' => 'ednaldo.vale@meme.com.br', 'cpf' => '444.444.444-03', 'plano' => $planoVipPlus],
            ['nome' => 'Caneta Azul (Manoel Gomes)', 'email' => 'manoel.caneta@meme.com.br', 'cpf' => '444.444.444-04', 'plano' => $planoVip],
            ['nome' => 'Inês Brasil', 'email' => 'ines.alo@meme.com.br', 'cpf' => '444.444.444-05', 'plano' => $planoVip],
            ['nome' => 'Gretchen (Rainha dos Memes)', 'email' => 'gretchen.conga@meme.com.br', 'cpf' => '444.444.444-06', 'plano' => $planoVip],
            ['nome' => 'Bambam (Hora do Show)', 'email' => 'bambam.birll@meme.com.br', 'cpf' => '444.444.444-07', 'plano' => $planoVip],
            ['nome' => 'Gil do Vigor (Brasiiil)', 'email' => 'gil.vigor@meme.com.br', 'cpf' => '444.444.444-08', 'plano' => $planoVipPlus],
            ['nome' => 'Naldo Benny (Chris Brown)', 'email' => 'naldo.tenis@meme.com.br', 'cpf' => '444.444.444-09', 'plano' => $planoVip],
            ['nome' => 'Casimiro Miguel (Meteu Essa)', 'email' => 'caze.vasco@meme.com.br', 'cpf' => '444.444.444-10', 'plano' => $planoVipPlus],
            ['nome' => 'Faustão (Errou!)', 'email' => 'faustao.churrasqueira@meme.com.br', 'cpf' => '444.444.444-11', 'plano' => $planoVipPlus],
            ['nome' => 'Agostinho Carrara', 'email' => 'agostinho.taxi@meme.com.br', 'cpf' => '444.444.444-12', 'plano' => $planoVip],
        ];

        foreach ($sociosMemes as $s) {
            Usuario::updateOrCreate(
                ['email' => $s['email']],
                [
                    'nome' => $s['nome'],
                    'data_nascimento' => '1985-04-20',
                    'numero_identificacao' => $s['cpf'],
                    'endereco' => 'Alameda da Internet, 100 - Chapecó/SC',
                    'telefone' => '(49) 97777-00' . rand(10, 99),
                    'password' => Hash::make('12345678'),
                    'tipo_perfil' => TipoPerfil::SOCIO,
                    'plano_id' => $s['plano']?->id,
                    'status_mensalidade' => StatusMensalidade::ATIVO,
                    'biometria' => true,
                ]
            );
        }

        // 5. Espectadores Comuns (18 Memes Brasileiros)
        $espectadoresMemes = [
            ['nome' => 'Carreta Furacão (Fofão)', 'email' => 'fofao.muro@meme.com.br', 'cpf' => '555.555.555-01'],
            ['nome' => 'Irmã Zuleide', 'email' => 'zuleide.bencao@meme.com.br', 'cpf' => '555.555.555-02'],
            ['nome' => 'Jeremias Muito Louco', 'email' => 'jeremias.cao@meme.com.br', 'cpf' => '555.555.555-03'],
            ['nome' => 'Luva de Pedreiro (Receba)', 'email' => 'luva.receba@meme.com.br', 'cpf' => '555.555.555-04'],
            ['nome' => 'Grávida de Taubaté', 'email' => 'gravida.quadrigemeos@meme.com.br', 'cpf' => '555.555.555-05'],
            ['nome' => 'Chico Moedas', 'email' => 'chico.tentei@meme.com.br', 'cpf' => '555.555.555-06'],
            ['nome' => 'Dona Irene (Me Dá Um Real)', 'email' => 'irene.umreal@meme.com.br', 'cpf' => '555.555.555-07'],
            ['nome' => 'Velho do Barreiro', 'email' => 'velho.barreiro@meme.com.br', 'cpf' => '555.555.555-08'],
            ['nome' => 'Cabo Daciolo (Glória a Deux)', 'email' => 'daciolo.monte@meme.com.br', 'cpf' => '555.555.555-09'],
            ['nome' => 'Tulla Luana (Web Diva)', 'email' => 'tulla.webdiva@meme.com.br', 'cpf' => '555.555.555-10'],
            ['nome' => 'Senhora (Volta Aqui Senhora)', 'email' => 'senhora.correndo@meme.com.br', 'cpf' => '555.555.555-11'],
            ['nome' => 'Nissim Ourfali (Baleia)', 'email' => 'nissim.barmitzvah@meme.com.br', 'cpf' => '555.555.555-12'],
            ['nome' => 'Ruth Lemos (Sanduíche-íche)', 'email' => 'ruth.sanduiche@meme.com.br', 'cpf' => '555.555.555-13'],
            ['nome' => 'Galo Cego (Não É Não)', 'email' => 'galo.cego@meme.com.br', 'cpf' => '555.555.555-14'],
            ['nome' => 'Lindomar (Sub-Zero Brasileiro)', 'email' => 'lindomar.voadora@meme.com.br', 'cpf' => '555.555.555-15'],
            ['nome' => 'Dollynho (Seu Amiguinho)', 'email' => 'dollynho.guarana@meme.com.br', 'cpf' => '555.555.555-16'],
            ['nome' => 'Serjão Berranteiro (Matador de Onça)', 'email' => 'serjao.berrante@meme.com.br', 'cpf' => '555.555.555-17'],
            ['nome' => 'Chaves do Oito (Isso Isso Isso)', 'email' => 'chaves.sanduiche@meme.com.br', 'cpf' => '555.555.555-18'],
        ];

        foreach ($espectadoresMemes as $e) {
            Usuario::updateOrCreate(
                ['email' => $e['email']],
                [
                    'nome' => $e['nome'],
                    'data_nascimento' => '1992-08-15',
                    'numero_identificacao' => $e['cpf'],
                    'endereco' => 'Rua dos Virais, 404 - Chapecó/SC',
                    'telefone' => '(49) 96666-00' . rand(10, 99),
                    'password' => Hash::make('12345678'),
                    'tipo_perfil' => TipoPerfil::ESPECTADOR,
                    'status_mensalidade' => StatusMensalidade::INATIVO,
                    'biometria' => false,
                ]
            );
        }
    }
}
