<?php

namespace App\Http\Controllers;

use App\Enums\StatusShow;
use App\Models\Show;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShowController extends Controller
{
    public function index(Request $request)
    {
        $query = Show::query();

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function ($q) use ($busca) {
                $q->where('titulo', 'like', "%{$busca}%")
                  ->orWhere('tipo', 'like', "%{$busca}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shows = $query->orderBy('data_hora', 'desc')->get();
        $statuses = StatusShow::cases();

        return view('shows.index', compact('shows', 'statuses'));
    }

    public function create()
    {
        $statuses = StatusShow::cases();
        return view('shows.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'titulo' => 'required|string|max:150',
            'tipo' => 'required|string|max:50',
            'data_hora' => 'required|date',
            'limite_pessoas' => 'required|integer|min:1',
            'preco_base' => 'required|numeric|min:0',
            'status' => ['required', Rule::enum(StatusShow::class)],
        ]);

        Show::create($dados);

        return redirect()->route('shows.index')->with('sucesso', 'Show cadastrado com sucesso!');
    }

    public function edit(Show $show)
    {
        $statuses = StatusShow::cases();
        return view('shows.edit', compact('show', 'statuses'));
    }

    public function update(Request $request, Show $show)
    {
        $dados = $request->validate([
            'titulo' => 'required|string|max:150',
            'tipo' => 'required|string|max:50',
            'data_hora' => 'required|date',
            'limite_pessoas' => 'required|integer|min:1',
            'preco_base' => 'required|numeric|min:0',
            'status' => ['required', Rule::enum(StatusShow::class)],
        ]);

        $show->update($dados);

        return redirect()->route('shows.index')->with('sucesso', 'Show atualizado com sucesso!');
    }

    public function destroy(Show $show)
    {
        $show->delete();
        return redirect()->route('shows.index')->with('sucesso', 'Show removido com sucesso!');
    }
}
