<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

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

    public function validateForm(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'data_nascimento' => 'required',
            'numero_identificacao' => 'required',
            'endereco' => 'required',
            'telefone' => 'required',
            'email' => 'required',
            'password' => 'required',
            'tipo_perfil' => 'required',
            'status_mensalidade' => 'required',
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
        $this->validateForm($request);

        Usuario::findOrFail($id)->update($request->all());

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
