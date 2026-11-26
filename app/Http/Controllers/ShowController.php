<?php

namespace App\Http\Controllers;

use App\Enums\StatusShow;
use App\Enums\TipoPerfil;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function index(Request $request): View
    {
        $query = Show::with(['apresentacoes.comediante'])
            ->withCount(['apresentacoes', 'ingressosReservas']);

        if ($request->filled('busca')) {
            $busca = $request->string('busca')->toString();
            $query->where(function ($q) use ($busca): void {
                $q->where('titulo', 'like', "%{$busca}%")
                    ->orWhere('tipo', 'like', "%{$busca}%")
                    ->orWhereHas('comediantes', function ($c) use ($busca): void {
                        $c->where('nome', 'like', "%{$busca}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $shows = $query->orderByDesc('data_hora')->orderByDesc('id')->get();
        $statuses = StatusShow::cases();

        return view('shows.index', compact('shows', 'statuses'));
    }

    public function create(): View
    {
        $show = new Show;
        $statuses = StatusShow::cases();
        $comediantes = $this->comediantesDisponiveis();

        return view('shows.create', compact('show', 'statuses', 'comediantes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validarShow($request);

        DB::transaction(function () use ($dados): void {
            $show = Show::create([
                'titulo' => $dados['titulo'],
                'tipo' => $dados['tipo'],
                'data_hora' => $dados['data_hora'],
                'limite_pessoas' => $dados['limite_pessoas'],
                'preco_base' => $dados['preco_base'],
                'status' => $dados['status'],
            ]);

            if (! empty($dados['comediantes'])) {
                $show->editarComedianteEData($dados['data_hora'], $dados['comediantes']);
            }
        });

        return redirect()->route('shows.index')->with('success', 'Show cadastrado com sucesso!');
    }

    public function show(Show $show): View
    {
        $show->load(['apresentacoes.comediante', 'ingressosReservas.usuario', 'ingressosReservas.espaco']);
        $comediantes = $this->comediantesDisponiveis();

        return view('shows.show', compact('show', 'comediantes'));
    }

    public function edit(Show $show): View
    {
        $show->load('comediantes');
        $statuses = StatusShow::cases();
        $comediantes = $this->comediantesDisponiveis();

        return view('shows.edit', compact('show', 'statuses', 'comediantes'));
    }

    public function update(Request $request, Show $show): RedirectResponse
    {
        $dados = $this->validarShow($request);

        DB::transaction(function () use ($request, $show, $dados): void {
            $show->update([
                'titulo' => $dados['titulo'],
                'tipo' => $dados['tipo'],
                'data_hora' => $dados['data_hora'],
                'limite_pessoas' => $dados['limite_pessoas'],
                'preco_base' => $dados['preco_base'],
                'status' => $dados['status'],
            ]);

            if ($request->boolean('sincronizar_comediantes')) {
                $show->editarComedianteEData($dados['data_hora'], $dados['comediantes'] ?? []);
            }
        });

        return redirect()->route('shows.index')->with('success', 'Show atualizado com sucesso!');
    }

    /**
     * Implementação do método editarComedianteEData() do diagrama de classes.
     */
    public function editarComedianteEData(Request $request, Show $show): RedirectResponse
    {
        $dados = $request->validate(
            [
                'data_hora' => ['required', 'date'],
                'comediantes' => ['nullable', 'array'],
                'comediantes.*' => [
                    'integer',
                    Rule::exists('usuarios', 'id')->where('tipo_perfil', TipoPerfil::COMEDIANTE->value),
                ],
            ],
            [
                'data_hora.required' => 'A data e hora do show são obrigatórias.',
                'data_hora.date' => 'Informe uma data e hora válidas.',
                'comediantes.*.exists' => 'Um dos comediantes selecionados é inválido.',
            ]
        );

        $show->editarComedianteEData($dados['data_hora'], $dados['comediantes'] ?? []);

        return redirect()
            ->route('shows.show', $show)
            ->with('success', 'Data e comediantes do show atualizados com sucesso!');
    }

    public function destroy(Show $show): RedirectResponse
    {
        $show->delete();

        return redirect()->route('shows.index')->with('success', 'Show removido com sucesso!');
    }

    private function comediantesDisponiveis()
    {
        return Usuario::where('tipo_perfil', TipoPerfil::COMEDIANTE->value)
            ->orderBy('nome')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validarShow(Request $request): array
    {
        return $request->validate(
            [
                'titulo' => ['required', 'string', 'max:150'],
                'tipo' => ['required', 'string', 'max:50'],
                'data_hora' => ['required', 'date'],
                'limite_pessoas' => ['required', 'integer', 'min:1'],
                'preco_base' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
                'status' => ['required', Rule::enum(StatusShow::class)],
                'comediantes' => ['nullable', 'array'],
                'comediantes.*' => [
                    'integer',
                    Rule::exists('usuarios', 'id')->where('tipo_perfil', TipoPerfil::COMEDIANTE->value),
                ],
            ],
            [
                'required' => 'O campo :attribute é obrigatório.',
                'integer' => 'O campo :attribute deve ser um número inteiro.',
                'numeric' => 'O campo :attribute deve ser numérico.',
                'min' => 'O campo :attribute não pode ser menor que :min.',
                'max' => 'O campo :attribute excedeu o limite permitido.',
                'date' => 'O campo :attribute deve conter uma data válida.',
                'comediantes.*.exists' => 'Um dos comediantes selecionados é inválido.',
            ],
            [
                'titulo' => 'título',
                'tipo' => 'tipo',
                'data_hora' => 'data e hora',
                'limite_pessoas' => 'limite de pessoas',
                'preco_base' => 'preço base',
                'status' => 'status',
            ]
        );
    }
}
