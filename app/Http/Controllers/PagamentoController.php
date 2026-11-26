<?php

namespace App\Http\Controllers;

use App\Enums\MetodoPagamento;
use App\Enums\OrigemPagamento;
use App\Enums\StatusPagamento;
use App\Models\IngressoReserva;
use App\Models\Pagamento;
use App\Models\Plano;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PagamentoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pagamento::with(['usuario', 'ingressoReserva.show', 'plano']);

        if ($request->filled('busca')) {
            $busca = $request->string('busca')->toString();
            $query->where(function ($q) use ($busca): void {
                $q->where('numero_nf', 'like', "%{$busca}%")
                    ->orWhereHas('usuario', function ($u) use ($busca): void {
                        $u->where('nome', 'like', "%{$busca}%")
                            ->orWhere('email', 'like', "%{$busca}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('origem')) {
            $query->where('origem', $request->string('origem')->toString());
        }

        if ($request->filled('metodo_pagamento')) {
            $query->where('metodo_pagamento', $request->string('metodo_pagamento')->toString());
        }

        $pagamentos = $query->orderByDesc('data_pagamento')->orderByDesc('id')->get();
        $statuses = StatusPagamento::cases();
        $origens = OrigemPagamento::cases();
        $metodos = MetodoPagamento::cases();

        return view('pagamentos.index', compact('pagamentos', 'statuses', 'origens', 'metodos'));
    }

    public function create(): View
    {
        $pagamento = new Pagamento;

        return view('pagamentos.create', array_merge(compact('pagamento'), $this->formOptions()));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validarPagamento($request);

        Pagamento::create($dados);

        return redirect()->route('pagamentos.index')->with('success', 'Pagamento registrado com sucesso!');
    }

    public function show(Pagamento $pagamento): View
    {
        $pagamento->load(['usuario', 'ingressoReserva.show', 'ingressoReserva.espaco', 'plano']);

        return view('pagamentos.show', compact('pagamento'));
    }

    public function edit(Pagamento $pagamento): View
    {
        return view('pagamentos.edit', array_merge(compact('pagamento'), $this->formOptions()));
    }

    public function update(Request $request, Pagamento $pagamento): RedirectResponse
    {
        $dados = $this->validarPagamento($request);

        $pagamento->update($dados);

        return redirect()->route('pagamentos.index')->with('success', 'Pagamento atualizado com sucesso!');
    }

    public function destroy(Pagamento $pagamento): RedirectResponse
    {
        $pagamento->delete();

        return redirect()->route('pagamentos.index')->with('success', 'Pagamento removido com sucesso!');
    }

    /**
     * Implementação do método processarReembolso() do diagrama de classes.
     */
    public function processarReembolso(Pagamento $pagamento): RedirectResponse
    {
        if (! $pagamento->processarReembolso()) {
            return redirect()
                ->back()
                ->with('error', 'Apenas pagamentos com status PAGO podem ser reembolsados.');
        }

        return redirect()
            ->back()
            ->with('success', "Reembolso do pagamento #{$pagamento->id} processado com sucesso!");
    }

    /**
     * Implementação do método gerarRelatorioVendas(data_inicio, data_fim) do diagrama de classes.
     */
    public function gerarRelatorioVendas(Request $request): View
    {
        $dados = $request->validate(
            [
                'data_inicio' => ['nullable', 'date'],
                'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            ],
            [
                'data_inicio.date' => 'Informe uma data inicial válida.',
                'data_fim.date' => 'Informe uma data final válida.',
                'data_fim.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
            ]
        );

        $dataInicio = $dados['data_inicio'] ?? now()->startOfMonth()->toDateString();
        $dataFim = $dados['data_fim'] ?? now()->toDateString();

        $relatorio = Pagamento::gerarRelatorioVendas($dataInicio, $dataFim);

        return view('pagamentos.relatorio', [
            'relatorio' => $relatorio,
            'dataInicio' => $dataInicio,
            'dataFim' => $dataFim,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'usuarios' => Usuario::orderBy('nome')->get(),
            'ingressos' => IngressoReserva::with(['show', 'usuario'])->orderByDesc('id')->get(),
            'planos' => Plano::orderBy('nome')->get(),
            'metodos' => MetodoPagamento::cases(),
            'origens' => OrigemPagamento::cases(),
            'statuses' => StatusPagamento::cases(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validarPagamento(Request $request): array
    {
        return $request->validate(
            [
                'usuario_id' => ['required', 'exists:usuarios,id'],
                'ingresso_reserva_id' => ['nullable', 'exists:ingressos_reservas,id'],
                'plano_id' => ['nullable', 'exists:planos,id'],
                'origem' => ['required', Rule::enum(OrigemPagamento::class)],
                'metodo_pagamento' => ['required', Rule::enum(MetodoPagamento::class)],
                'valor' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
                'data_pagamento' => ['nullable', 'date'],
                'status' => ['required', Rule::enum(StatusPagamento::class)],
                'numero_nf' => ['nullable', 'string', 'max:50'],
                'link_nf' => ['nullable', 'url', 'max:255'],
            ],
            [
                'required' => 'O campo :attribute é obrigatório.',
                'exists' => 'O :attribute selecionado não foi encontrado.',
                'numeric' => 'O campo :attribute deve ser um valor numérico.',
                'min' => 'O campo :attribute não pode ser negativo.',
                'date' => 'Informe uma data válida para :attribute.',
                'url' => 'O campo :attribute deve ser uma URL válida.',
                'max' => 'O campo :attribute excedeu o limite de caracteres.',
            ],
            [
                'usuario_id' => 'usuário',
                'ingresso_reserva_id' => 'ingresso/reserva',
                'plano_id' => 'plano',
                'origem' => 'origem',
                'metodo_pagamento' => 'método de pagamento',
                'valor' => 'valor',
                'data_pagamento' => 'data do pagamento',
                'status' => 'status',
                'numero_nf' => 'número da NF',
                'link_nf' => 'link da NF',
            ]
        );
    }
}
