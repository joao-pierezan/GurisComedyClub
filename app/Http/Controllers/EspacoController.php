<?php

namespace App\Http\Controllers;

use App\Charts\EspacoChart;
use App\Models\Espaco;
use App\Enums\TipoEspaco;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EspacoController extends Controller
{
    public function index(Request $request)
    {
        $query = Espaco::query();

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function ($q) use ($busca) {
                $q->where('numero', 'like', "%{$busca}%")
                  ->orWhere('descricao', 'like', "%{$busca}%");
            });
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $espacos = $query->orderBy('tipo')->orderBy('numero')->get();
        $tipos = TipoEspaco::cases();

        return view('espacos.index', compact('espacos', 'tipos'));
    }

    public function create()
    {
        $tipos = TipoEspaco::cases();
        return view('espacos.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => ['required', Rule::enum(TipoEspaco::class)],
            'numero' => 'required|integer|min:1',
            'capacidade' => 'required|integer|min:1',
            'descricao' => 'required|string|max:255',
        ]);

        Espaco::create($dados);

        return redirect()->route('espacos.index')->with('sucesso', 'Espaço cadastrado com sucesso!');
    }

    public function edit(Espaco $espaco)
    {
        $tipos = TipoEspaco::cases();
        return view('espacos.edit', compact('espaco', 'tipos'));
    }

    public function update(Request $request, Espaco $espaco)
    {
        $dados = $request->validate([
            'tipo' => ['required', Rule::enum(TipoEspaco::class)],
            'numero' => 'required|integer|min:1',
            'capacidade' => 'required|integer|min:1',
            'descricao' => 'required|string|max:255',
        ]);

        $espaco->update($dados);

        return redirect()->route('espacos.index')->with('sucesso', 'Espaço atualizado com sucesso!');
    }

    public function destroy(Espaco $espaco)
    {
        $espaco->delete();
        return redirect()->route('espacos.index')->with('sucesso', 'Espaço removido com sucesso!');
    }

    public function chart(EspacoChart $chart)
    {
        return view('espacos.chart', ['chart' => $chart->build()]);
    }
}
