<?php

namespace App\Http\Controllers;

use App\Enums\StatusMensalidade;
use App\Enums\TipoPerfil;
use App\Http\Requests\RegisterRequest;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    // Mostra o formulário de cadastro
    public function create(): View
    {
        return view('auth.register');
    }

    // Salva o novo usuário no banco
    public function store(RegisterRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        Usuario::create([
            'nome' => $dados['nome'],
            'data_nascimento' => $dados['data_nascimento'],
            'numero_identificacao' => $dados['numero_identificacao'],
            'endereco' => $dados['endereco'],
            'telefone' => $dados['telefone'],
            'email' => $dados['email'],
            'password' => Hash::make($dados['password']),
            // Definidos pelo servidor: todo cadastro público entra como espectador,
            // sem plano e sem mensalidade. Perfis maiores só a administração concede.
            'tipo_perfil' => TipoPerfil::ESPECTADOR->value,
            'status_mensalidade' => StatusMensalidade::INATIVO->value,
            'biometria' => false,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Cadastro realizado com sucesso! Entre com seu e-mail e senha.');
    }
}
