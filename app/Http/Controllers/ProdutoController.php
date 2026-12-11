<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdutoController extends Controller
{
    // LISTAR: mostra todos os produtos do cardápio
    public function index()
    {
        $dados = Produto::orderBy('nome')->get();

        return view('produtos.list', compact('dados'));
    }

    // BUSCAR: filtra pelo nome e/ou pela categoria
    public function search(Request $request)
    {
        $query = Produto::query();

        if (! empty($request->busca)) {
            $query->where('nome', 'like', "%{$request->busca}%");
        }

        if (! empty($request->categoria)) {
            $query->where('categoria', $request->categoria);
        }

        $dados = $query->orderBy('nome')->get();

        return view('produtos.list', compact('dados'));
    }

    // FORMULÁRIO DE CADASTRO: manda um produto vazio para o mesmo form da edição
    public function create()
    {
        $data = new Produto();

        return view('produtos.form', compact('data'));
    }

    // SALVAR
    public function store(Request $request)
    {
        $this->validar($request);

        $dados = $request->only('nome', 'categoria', 'preco', 'descricao');

        // Upload: salva o arquivo em storage/app/public/produtos e guarda o caminho no banco
        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('produtos', 'public');
        }

        Produto::create($dados);

        return redirect()->route('produtos.index')->with('success', 'Produto cadastrado com sucesso!');
    }

    // FORMULÁRIO DE EDIÇÃO
    public function edit($id)
    {
        $data = Produto::findOrFail($id);

        return view('produtos.form', compact('data'));
    }

    // ATUALIZAR
    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);

        $this->validar($request);

        $dados = $request->only('nome', 'categoria', 'preco', 'descricao');

        // Se veio uma imagem nova: apaga a antiga da pasta e salva a nova
        if ($request->hasFile('imagem')) {
            if ($produto->imagem) {
                Storage::disk('public')->delete($produto->imagem);
            }
            $dados['imagem'] = $request->file('imagem')->store('produtos', 'public');
        }

        $produto->update($dados);

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }

    // DELETAR: primeiro apaga o arquivo da imagem da pasta, depois o registro do banco
    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);

        if ($produto->imagem) {
            Storage::disk('public')->delete($produto->imagem);
        }

        $produto->delete();

        return redirect()->route('produtos.index')->with('success', 'Produto removido com sucesso!');
    }

    // VALIDAÇÃO: usada no store e no update
    private function validar(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:80',
            'categoria' => 'required|in:Bebida,Comida,Sobremesa',
            'preco' => 'required|numeric|min:0|max:9999',
            'descricao' => 'required|string|max:500',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => 'O campo :attribute é obrigatório.',
            'in' => 'Escolha uma categoria válida.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'preco.min' => 'O preço não pode ser negativo.',
            'max' => 'O campo :attribute passou do limite permitido.',
            'image' => 'O arquivo enviado deve ser uma imagem.',
            'mimes' => 'A imagem deve ser JPG, PNG ou WEBP.',
            'imagem.max' => 'A imagem pode ter no máximo 2 MB.',
        ], [
            'nome' => 'nome',
            'categoria' => 'categoria',
            'preco' => 'preço',
            'descricao' => 'descrição',
            'imagem' => 'imagem',
        ]);
    }
}
