<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Usuario;
use Illuminate\Http\Request;
use App\Models\Comentario;

class ComentariosController extends Controller
{
    public function index(){
        $dados = Comentario::with('usuario')->get(); // carrega os usuários junto

        return view('comentarios.list', compact('dados'));
    }

    public function create(Request $request){
        $usuario = Usuario::all();
        $data = new Comentario();

        return view('comentarios.form', compact('data', 'usuario'));
    }

    public function validateForm(Request $request, $id = null)
    {
        $request->validate([
            'usuario_id'=> 'required',
            'nota'=> 'required|numeric|min:0|max:10',
            'texto'=> 'required'
        ], [
            'usuario_id.required'=> "O usuário é obrigatório",
            'nota.required'=> "A nota é obrigatória",
            'texto.required'=> "A resenha é obrigatória"
        ]);
    }

    public function store(Request $request)
    {
        $this->validateForm($request);

        // salva só nota e texto na tabela comentarios
        $comentario = Comentario::create($request->only('nota', 'texto'));

        // salva o usuário na tabela pivô comentarios_usuarios
        $comentario->usuario()->sync([$request->usuario_id]);

        return redirect('comentarios')->with("success", 'registro salvo!!!');
    }

    public function edit($id){
        $data = Comentario::findOrFail($id);
        $usuario = Usuario::all();

        return view('comentarios.form', compact('data','usuario'));
    }

    public function update(Request $request, $id)
    {
        $this->validateForm($request, $id);

        $comentario = Comentario::findOrFail($id);
        $comentario->update($request->only('nota', 'texto'));

        // atualiza o usuário na tabela pivô
        $comentario->usuario()->sync([$request->usuario_id]);

        return redirect('comentarios')->with("success", 'Registro atualizado');
    }

    public function destroy($id)
    {
        $comentario = Comentario::findOrFail($id);

        // remove os vínculos da tabela pivô antes de apagar
        $comentario->usuario()->detach();
        $comentario->delete();

        return redirect('comentarios')->with("success", 'registro apagado do banco de dados');
    }

    public function search(Request $request)
    {
        $busca = $request->input('busca');

        $dados = Comentario::with('usuario')
            ->where('texto', 'like', "%{$busca}%")
            ->orWhere('nota', 'like', "%{$busca}%")
            ->orWhereHas('usuario', function ($query) use ($busca) { // busca o nome na tabela de usuários
                $query->where('nome', 'like', "%{$busca}%");
            })
            ->get();

        return view('comentarios.list', compact('dados')); // corrigido: era 'comentarios'
    }
    public function relatorio()
    {
        $dados = Comentario::with('usuario')->get();

        $pdf = Pdf::loadView('comentarios.relatorio', [
            'titulo' => 'Relatório de Comentários',
            'dados'  => $dados,
        ]);

        return $pdf->download('relatorio_comentarios.pdf');
    }
}