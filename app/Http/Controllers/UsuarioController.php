<?php

namespace App\Http\Controllers;

use App\Enums\TipoMensalidade;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index()
    {
        $dados = Usuario::all();


        return view('usuario.list')->with(['dados' => $dados]);
    }

    public function create()
    {
        return view('usuario.form');
    }

    // $editando = true na edição: a senha passa a ser opcional (em branco = mantém a atual)
    public function validateForm(Request $request, bool $editando = false)
    {
        $request->validate([
            'nome' => 'required',
            'data_nascimento' => 'required',
            'numero_identificacao' => 'required',
            'endereco' => 'required',
            'telefone' => 'required',
            'email' => 'required',
            'password' => $editando ? 'nullable' : 'required',
            'tipo_perfil' => 'required',
            'status_mensalidade' => 'required',
            'tipo_mensalidade' => ['required', Rule::enum(TipoMensalidade::class)],
            'biometria' => 'required',

        ], [
            'nome.required' => 'O :attribute é obrigatório',
            'data_nascimento.required' => 'O :attribute é obrigatório',
            'numero_identificacao' => 'O :attribute é obrigatório',
            'endereco.required' => 'O :attribute é obrigatório',
            'telefone.required' => 'O :attribute é obrigatório',
            'email.required' => 'O :attribute é obrigatório',
            'password.required' => 'O :attribute é obrigatório',
            'tipo_perfil.required' => 'O :attribute é obrigatório',
            'status_mensalidade.required' => 'O :attribute é obrigatório',
            'tipo_mensalidade.required' => 'O :attribute é obrigatório',
            'tipo_mensalidade.enum' => 'O :attribute selecionado é inválido',
            'biometria.required' => 'O :attribute é obrigatório',

        ]);
    }

    public function store(Request $request)
    {
        $this->validateForm($request);

        Usuario::create($request->all());

        return redirect('usuario')->with('success', 'Registro Salvo com sucesso!');
    }

    public function edit($id)
    {
        $data = Usuario::findOrFail($id);

        return view('usuario.form', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $this->validateForm($request, editando: true);

        $dados = $request->all();

        // Senha em branco na edição: não altera a senha atual
        if (blank($dados['password'] ?? null)) {
            unset($dados['password']);
        }

        Usuario::findOrFail($id)->update($dados);

        return redirect('usuario')->with('success', 'Registro Atualizado com sucesso!');
    }

    public function destroy($id)
    {
        Usuario::destroy($id);

        return redirect('usuario')->with('success', 'Registro removido com sucesso!');
    }

    public function search(Request $request)
    {
        if (! empty($request->valor)) {
            $dados = Usuario::where(
                $request->tipo,
                'like',
                "%$request->valor%"
            )->get();
        } else {
            $dados = Usuario::all();
        }

        return view('usuario.list', compact('dados'));
    }
}
