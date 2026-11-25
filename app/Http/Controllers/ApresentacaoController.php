<?php

namespace App\Http\Controllers;

use App\Enums\TipoPerfil;
use App\Models\Apresentacao;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ApresentacaoController extends Controller
{
    // LISTAR: catálogo com todas as apresentações
    public function index()
    {
        // with() já carrega o show e o comediante de cada apresentação (mostra o nome em vez do ID)
        $dados = Apresentacao::with(['show', 'comediante'])->orderBy('titulo')->get();

        return view('apresentacoes.list', array_merge(compact('dados'), $this->opcoesSelect()));
    }

    // BUSCAR: por título, por show e/ou por comediante
    public function search(Request $request)
    {
        $query = Apresentacao::with(['show', 'comediante']);

        if (! empty($request->valor)) {
            $query->where('titulo', 'like', "%{$request->valor}%");
        }

        if (! empty($request->show_id)) {
            $query->where('show_id', $request->show_id);
        }

        if (! empty($request->comediante_id)) {
            $query->where('comediante_id', $request->comediante_id);
        }

        $dados = $query->orderBy('titulo')->get();

        return view('apresentacoes.list', array_merge(compact('dados'), $this->opcoesSelect()));
    }

    // FORMULÁRIO DE CADASTRO
    public function create()
    {
        $data = new Apresentacao();

        return view('apresentacoes.form', array_merge(compact('data'), $this->opcoesSelect()));
    }

    // SALVAR
    public function store(Request $request)
    {
        $this->validar($request);

        $dados = $request->only(['show_id', 'comediante_id', 'titulo', 'descricao', 'duracao_minutos']);

        // Upload: salva em storage/app/public/apresentacoes e guarda o caminho no banco
        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('apresentacoes', 'public');
        }

        Apresentacao::create($dados);

        return redirect()->route('apresentacoes.index')->with('success', 'Apresentação cadastrada com sucesso!');
    }

    // FORMULÁRIO DE EDIÇÃO
    public function edit($id)
    {
        $data = Apresentacao::findOrFail($id);

        return view('apresentacoes.form', array_merge(compact('data'), $this->opcoesSelect()));
    }

    // ATUALIZAR
    public function update(Request $request, $id)
    {
        $apresentacao = Apresentacao::findOrFail($id);

        $this->validar($request, $apresentacao->id);

        $dados = $request->only(['show_id', 'comediante_id', 'titulo', 'descricao', 'duracao_minutos']);

        // Se veio uma imagem nova: apaga a antiga do disco e salva a nova
        if ($request->hasFile('imagem')) {
            if ($apresentacao->imagem) {
                Storage::disk('public')->delete($apresentacao->imagem);
            }
            $dados['imagem'] = $request->file('imagem')->store('apresentacoes', 'public');
        }

        $apresentacao->update($dados);

        return redirect()->route('apresentacoes.index')->with('success', 'Apresentação atualizada com sucesso!');
    }

    // DELETAR: remove o arquivo da imagem e depois o registro
    public function destroy($id)
    {
        $apresentacao = Apresentacao::findOrFail($id);

        if ($apresentacao->imagem) {
            Storage::disk('public')->delete($apresentacao->imagem);
        }

        $apresentacao->delete();

        return redirect()->route('apresentacoes.index')->with('success', 'Apresentação removida com sucesso!');
    }

    // Dados dos <select>: lista de shows e lista de usuários que são comediantes
    private function opcoesSelect()
    {
        return [
            'shows' => Show::orderBy('data_hora')->get(),
            'comediantes' => Usuario::where('tipo_perfil', TipoPerfil::COMEDIANTE->value)->orderBy('nome')->get(),
        ];
    }

    // VALIDAÇÃO: usada no store e no update ($id serve para ignorar a própria apresentação no "unique")
    private function validar(Request $request, $id = null)
    {
        $request->validate([
            'show_id' => 'required|exists:shows,id',
            'comediante_id' => [
                'required',
                // precisa existir na tabela usuarios E ser do tipo COMEDIANTE
                Rule::exists('usuarios', 'id')->where('tipo_perfil', TipoPerfil::COMEDIANTE->value),
                // o mesmo comediante não pode estar duas vezes no mesmo show
                Rule::unique('apresentacoes', 'comediante_id')->where('show_id', $request->show_id)->ignore($id),
            ],
            'titulo' => 'required|string|max:150',
            'descricao' => 'required|string|max:1000',
            'duracao_minutos' => 'required|integer|min:1|max:240',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => 'O campo :attribute é obrigatório.',
            'exists' => 'O :attribute selecionado é inválido.',
            'comediante_id.unique' => 'Esse comediante já tem uma apresentação nesse show.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'duracao_minutos.min' => 'A duração deve ser de pelo menos 1 minuto.',
            'duracao_minutos.max' => 'A duração pode ser de no máximo 240 minutos.',
            'max' => 'O campo :attribute passou do limite de caracteres.',
            'image' => 'O arquivo enviado deve ser uma imagem.',
            'mimes' => 'A imagem deve ser JPG, PNG ou WEBP.',
            'imagem.max' => 'A imagem pode ter no máximo 2 MB.',
        ], [
            'show_id' => 'show',
            'comediante_id' => 'comediante',
            'titulo' => 'título',
            'descricao' => 'descrição',
            'duracao_minutos' => 'duração',
            'imagem' => 'imagem',
        ]);
    }
}
