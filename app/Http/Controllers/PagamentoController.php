<?php

namespace App\Http\Controllers;

use App\Charts\PagamentoChart;
use App\Models\Pagamento;
use App\Models\Usuario;
use App\Models\IngressoReserva;
use App\Models\Plano;
use App\Enums\MetodoPagamento;
use App\Enums\OrigemPagamento;
use App\Enums\StatusPagamento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PagamentoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pagamento::with(['usuario', 'ingressoReserva', 'plano']);

        // Barra de pesquisa (por número NF ou nome/email do usuário)
        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function ($q) use ($busca) {
                $q->where('numero_nf', 'like', "%{$busca}%")
                  ->orWhereHas('usuario', function ($u) use ($busca) {
                      $u->where('nome', 'like', "%{$busca}%")
                        ->orWhere('email', 'like', "%{$busca}%");
                  });
            });
        }

        // Filtro por status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtro por origem
        if ($request->filled('origem')) {
            $query->where('origem', $request->origem);
        }

        $pagamentos = $query->orderByDesc('data_pagamento')->orderByDesc('id')->get();
        $statuses = StatusPagamento::cases();
        $origens = OrigemPagamento::cases();

        return view('pagamentos.index', compact('pagamentos', 'statuses', 'origens'));
    }

    public function create()
    {
        $usuarios = Usuario::orderBy('nome')->get();
        $ingressos = IngressoReserva::orderByDesc('id')->get();
        $planos = Plano::orderBy('nome')->get();
        $metodos = MetodoPagamento::cases();
        $origens = OrigemPagamento::cases();
        $statuses = StatusPagamento::cases();

        return view('pagamentos.create', compact(
            'usuarios', 'ingressos', 'planos', 'metodos', 'origens', 'statuses'
        ));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'ingresso_reserva_id' => 'nullable|exists:ingressos_reservas,id',
            'plano_id' => 'nullable|exists:planos,id',
            'origem' => ['required', Rule::enum(OrigemPagamento::class)],
            'metodo_pagamento' => ['required', Rule::enum(MetodoPagamento::class)],
            'valor' => 'required|numeric|min:0',
            'data_pagamento' => 'nullable|date',
            'status' => ['required', Rule::enum(StatusPagamento::class)],
            'numero_nf' => 'nullable|string|max:100',
            'link_nf' => 'nullable|url|max:255',
        ]);

        Pagamento::create($dados);

        return redirect()->route('pagamentos.index')->with('sucesso', 'Pagamento registrado com sucesso!');
    }

    public function edit(Pagamento $pagamento)
    {
        $usuarios = Usuario::orderBy('nome')->get();
        $ingressos = IngressoReserva::orderByDesc('id')->get();
        $planos = Plano::orderBy('nome')->get();
        $metodos = MetodoPagamento::cases();
        $origens = OrigemPagamento::cases();
        $statuses = StatusPagamento::cases();

        return view('pagamentos.edit', compact(
            'pagamento', 'usuarios', 'ingressos', 'planos', 'metodos', 'origens', 'statuses'
        ));
    }

    public function update(Request $request, Pagamento $pagamento)
    {
        $dados = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'ingresso_reserva_id' => 'nullable|exists:ingressos_reservas,id',
            'plano_id' => 'nullable|exists:planos,id',
            'origem' => ['required', Rule::enum(OrigemPagamento::class)],
            'metodo_pagamento' => ['required', Rule::enum(MetodoPagamento::class)],
            'valor' => 'required|numeric|min:0',
            'data_pagamento' => 'nullable|date',
            'status' => ['required', Rule::enum(StatusPagamento::class)],
            'numero_nf' => 'nullable|string|max:100',
            'link_nf' => 'nullable|url|max:255',
        ]);

        $pagamento->update($dados);

        return redirect()->route('pagamentos.index')->with('sucesso', 'Pagamento atualizado com sucesso!');
    }

    public function destroy(Pagamento $pagamento)
    {
        $pagamento->delete();
        return redirect()->route('pagamentos.index')->with('sucesso', 'Pagamento removido com sucesso!');
    }

    public function chart(PagamentoChart $chart)
    {
        return view('pagamentos.chart', ['chart' => $chart->build()]);
    }
}
