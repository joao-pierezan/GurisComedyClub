<?php

namespace App\Http\Controllers;

use App\Models\Plano;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PlanoController extends Controller
{
    // LISTAR: mostra todos os planos em formato de vitrine
    public function index()
    {
        // withCount('usuarios') cria o campo "usuarios_count" com quantos sócios cada plano tem (1:N)
        $dados = Plano::withCount('usuarios')->orderBy('valor_mensal')->get();

        return view('planos.list', compact('dados'));
    }

    // BUSCAR: filtra pelo nome e/ou se permite camarote
    public function search(Request $request)
    {
        $query = Plano::withCount('usuarios');

        if (! empty($request->valor)) {
            $query->where('nome', 'like', "%{$request->valor}%");
        }

        // "0" e "1" são valores válidos, por isso não usamos empty() aqui
        if ($request->camarote !== null && $request->camarote !== '') {
            $query->where('permite_camarote', $request->camarote);
        }

        $dados = $query->orderBy('valor_mensal')->get();

        return view('planos.list', compact('dados'));
    }

    // FORMULÁRIO DE CADASTRO: manda um plano vazio para o mesmo form da edição
    public function create()
    {
        $data = new Plano();

        return view('planos.form', compact('data'));
    }

    // SALVAR
    public function store(Request $request)
    {
        $this->validar($request);

        $dados = $this->montarDados($request);

        // Upload: salva o arquivo em storage/app/public/planos e guarda o caminho no banco
        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('planos', 'public');
        }

        Plano::create($dados);

        return redirect()->route('planos.index')->with('success', 'Plano cadastrado com sucesso!');
    }

    // FORMULÁRIO DE EDIÇÃO
    public function edit($id)
    {
        $data = Plano::findOrFail($id);

        return view('planos.form', compact('data'));
    }

    // ATUALIZAR
    public function update(Request $request, $id)
    {
        $plano = Plano::findOrFail($id);

        $this->validar($request, $plano->id);

        $dados = $this->montarDados($request);

        // Se veio uma imagem nova: apaga a antiga do disco e salva a nova
        if ($request->hasFile('imagem')) {
            if ($plano->imagem) {
                Storage::disk('public')->delete($plano->imagem);
            }
            $dados['imagem'] = $request->file('imagem')->store('planos', 'public');
        }

        $plano->update($dados);

        return redirect()->route('planos.index')->with('success', 'Plano atualizado com sucesso!');
    }

    // DELETAR: remove o arquivo da imagem e depois o registro
    public function destroy($id)
    {
        $plano = Plano::findOrFail($id);

        if ($plano->imagem) {
            Storage::disk('public')->delete($plano->imagem);
        }

        // Os sócios desse plano não são apagados: o banco coloca plano_id = null (onDelete set null)
        $plano->delete();

        return redirect()->route('planos.index')->with('success', 'Plano removido com sucesso!');
    }

    // Pega só os campos do formulário que vão para o banco
    private function montarDados(Request $request)
    {
        return [
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'valor_mensal' => $request->valor_mensal,
            // checkbox: true se marcado, false se não
            'permite_camarote' => $request->boolean('permite_camarote'),
        ];
    }

    // VALIDAÇÃO: usada no store e no update ($id serve para ignorar o próprio plano no "unique")
    private function validar(Request $request, $id = null)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:50', Rule::unique('planos', 'nome')->ignore($id)],
            'descricao' => 'required|string|max:1000',
            'valor_mensal' => 'required|numeric|min:0|max:99999',
            'permite_camarote' => 'nullable|boolean',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => 'O campo :attribute é obrigatório.',
            'unique' => 'Já existe um plano com esse :attribute.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'min' => 'O campo :attribute não pode ser negativo.',
            'max' => 'O campo :attribute passou do limite permitido.',
            'image' => 'O arquivo enviado deve ser uma imagem.',
            'mimes' => 'A imagem deve ser JPG, PNG ou WEBP.',
            'imagem.max' => 'A imagem pode ter no máximo 2 MB.',
        ], [
            'nome' => 'nome',
            'descricao' => 'benefícios',
            'valor_mensal' => 'valor mensal',
            'imagem' => 'imagem',
        ]);
    }
}
