<?php

namespace App\Http\Controllers;

use App\Models\IngressoReserva;
use App\Models\Portaria;
use App\Models\Usuario;
use Illuminate\Http\Request;

class PortariaController extends Controller
{
    public function index(){

        $dados = Portaria::with(['usuario', 'ingressoReserva'])->get();

        return view('portaria.list')->with(['dados' => $dados]);

    }

    public function create()
    {
        $data = new Portaria();
        $usuarios = Usuario::all();
        $ingressosReservas = IngressoReserva::all();

        return view('portaria.form', compact('data', 'usuarios', 'ingressosReservas'));
    }

    public function store(Request $request){

        $this->validateForm($request);

        Portaria::create($request->all());

        return redirect()->route('portaria.index')->with('success', 'Registro Salvo com sucesso!');
    }

   public function validateForm(Request $request)
{
    $request->validate([
        'usuario_id' => 'required|exists:usuarios,id',
        'ingresso_reserva_id' => 'nullable|exists:ingressos_reservas,id',
        'data_hora_acesso' => 'required|date',
        'metodo_leitura' => 'required|string|max:50',
        'local_acesso' => 'required|string|max:50',
    ], [
        'usuario_id.required' => 'O :attribute é obrigatório',
        'usuario_id.exists' => 'O usuário selecionado não existe',
        'ingresso_reserva_id.exists' => 'A reserva de ingresso selecionada não existe',
        'data_hora_acesso.required' => 'O :attribute é obrigatório',
        'data_hora_acesso.date' => 'O :attribute deve ser uma data válida',
        'metodo_leitura.required' => 'O :attribute é obrigatório',
        'local_acesso.required' => 'O :attribute é obrigatório',
    ]);
}
    public function edit($id){

       $data = Portaria::findOrFail($id);
        $usuarios = Usuario::all();
        $ingressosReservas = IngressoReserva::all();

        return view('portaria.form', compact('data', 'usuarios', 'ingressosReservas'));
    }
    public function update(Request $request, $id)
    {
        $this->validateForm($request);

        Portaria::findOrFail($id)->update($request->all());

        return redirect()->route('portaria.index')->with('success', 'Registro Atualizado com sucesso!');
    }

     public function destroy($id)
    {
        Portaria::destroy($id);

        return redirect()->route('portaria.index')->with('success', 'Entrada removida com sucesso');}

    public function search(Request $request)
    {
        // Só aceita pesquisar pelas colunas que aparecem no select da tela
        $tipo = in_array($request->tipo, ['metodo_leitura', 'local_acesso', 'data_hora_acesso'])
            ? $request->tipo
            : 'metodo_leitura';

        if (! empty($request->valor)) {
            $dados = Portaria::with(['usuario', 'ingressoReserva'])
                ->where($tipo, 'like', "%$request->valor%")
                ->get();
        } else {
            $dados = Portaria::with(['usuario', 'ingressoReserva'])->get();
        }

        return view('portaria.list', compact('dados'));
    }

}
