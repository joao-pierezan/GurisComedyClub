<?php

namespace App\Http\Controllers;

use App\Enums\StatusIngresso;
use App\Enums\TipoEspaco;
use App\Enums\TipoIngresso;
use App\Enums\TipoPerfil;
use App\Models\Espaco;
use App\Models\IngressoReserva;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;

class IngressoReservaController extends Controller
{
    public function index(Request $request): View
    {
        $query = IngressoReserva::with(['usuario', 'show', 'espaco']);

        if ($request->filled('busca')) {
            $busca = $request->string('busca')->toString();
            $query->where(function ($q) use ($busca): void {
                $q->where('qr_code', 'like', "%{$busca}%")
                    ->orWhereHas('usuario', function ($u) use ($busca): void {
                        $u->where('nome', 'like', "%{$busca}%")
                            ->orWhere('email', 'like', "%{$busca}%");
                    });
            });
        }

        if ($request->filled('show_id')) {
            $query->where('show_id', $request->integer('show_id'));
        }

        if ($request->filled('tipo_ingresso')) {
            $query->where('tipo_ingresso', $request->string('tipo_ingresso')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $ingressos = $query->orderByDesc('data_reserva')->orderByDesc('id')->get();
        $shows = Show::orderByDesc('data_hora')->get();
        $tipos = TipoIngresso::cases();
        $statuses = StatusIngresso::cases();
        $socios = Usuario::with('plano')
            ->where('tipo_perfil', TipoPerfil::SOCIO->value)
            ->orderBy('nome')
            ->get();
        $espacos = Espaco::orderBy('tipo')->orderBy('numero')->get();

        return view('ingressos.index', compact(
            'ingressos',
            'shows',
            'tipos',
            'statuses',
            'socios',
            'espacos'
        ));
    }

    public function create(): View
    {
        $ingresso = new IngressoReserva;

        return view('ingressos.create', array_merge(compact('ingresso'), $this->formOptions()));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validarIngresso($request);

        try {
            IngressoReserva::comprarIngresso($dados);
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['espaco_id' => $e->getMessage()]);
        }

        return redirect()->route('ingressos.index')->with('success', 'Ingresso/reserva registrado com sucesso!');
    }

    public function show(IngressoReserva $ingresso): View
    {
        $ingresso->load(['usuario.plano', 'show', 'espaco', 'pagamentos']);
        $shows = Show::orderByDesc('data_hora')->get();
        $espacos = Espaco::orderBy('tipo')->orderBy('numero')->get();

        return view('ingressos.show', compact('ingresso', 'shows', 'espacos'));
    }

    public function edit(IngressoReserva $ingresso): View
    {
        return view('ingressos.edit', array_merge(compact('ingresso'), $this->formOptions()));
    }

    public function update(Request $request, IngressoReserva $ingresso): RedirectResponse
    {
        $dados = $this->validarIngresso($request);

        $status = StatusIngresso::from($dados['status']);
        $tipo = TipoIngresso::from($dados['tipo_ingresso']);

        if ($status === StatusIngresso::CANCELADA) {
            $dados['espaco_id'] = null;
        } elseif (! empty($dados['espaco_id'])) {
            $espaco = Espaco::findOrFail((int) $dados['espaco_id']);
            if ($espaco->tipo === TipoEspaco::CAMAROTE && $tipo !== TipoIngresso::VIP_PLUS) {
                throw ValidationException::withMessages([
                    'espaco_id' => 'Camarotes são exclusivos para ingressos VIP Plus.',
                ]);
            }
            if (! $espaco->consultarDisponibilidade((int) $dados['show_id'], $ingresso->id)) {
                throw ValidationException::withMessages([
                    'espaco_id' => 'O espaço selecionado já está reservado para este show.',
                ]);
            }
        }

        if (empty($dados['qr_code']) && $status !== StatusIngresso::CANCELADA) {
            $dados['qr_code'] = (string) Str::uuid();
        }

        $ingresso->update($dados);

        return redirect()->route('ingressos.index')->with('success', 'Ingresso/reserva atualizado com sucesso!');
    }

    public function destroy(IngressoReserva $ingresso): RedirectResponse
    {
        $ingresso->delete();

        return redirect()->route('ingressos.index')->with('success', 'Ingresso/reserva removido com sucesso!');
    }

    /**
     * Implementação do método emitirIngressoVIP() do diagrama de classes.
     */
    public function emitirVip(Request $request): RedirectResponse
    {
        $dados = $request->validate(
            [
                'usuario_id' => ['required', 'exists:usuarios,id'],
                'show_id' => ['required', 'exists:shows,id'],
                'espaco_id' => ['nullable', 'exists:espacos,id'],
            ],
            [
                'required' => 'O campo :attribute é obrigatório.',
                'exists' => 'O :attribute selecionado não foi encontrado.',
            ],
            [
                'usuario_id' => 'sócio',
                'show_id' => 'show',
                'espaco_id' => 'espaço',
            ]
        );

        $usuario = Usuario::with('plano')->findOrFail((int) $dados['usuario_id']);
        $show = Show::findOrFail((int) $dados['show_id']);
        $espaco = ! empty($dados['espaco_id']) ? Espaco::findOrFail((int) $dados['espaco_id']) : null;

        try {
            $ingresso = IngressoReserva::emitirIngressoVIP($usuario, $show, $espaco);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('ingressos.show', $ingresso)
            ->with('success', 'Ingresso VIP emitido com sucesso!');
    }

    /**
     * Implementação do método reservarMesa() do diagrama de classes.
     */
    public function reservarMesa(Request $request, IngressoReserva $ingresso): RedirectResponse
    {
        $dados = $request->validate([
            'espaco_id' => ['nullable', 'exists:espacos,id'],
        ]);

        $espaco = ! empty($dados['espaco_id']) ? Espaco::findOrFail((int) $dados['espaco_id']) : null;

        try {
            $ok = $ingresso->reservarMesa($espaco);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        if (! $ok) {
            return redirect()->back()->with('error', 'Não é possível alterar o espaço de um ingresso cancelado ou utilizado.');
        }

        return redirect()
            ->route('ingressos.show', $ingresso)
            ->with('success', $espaco ? 'Espaço reservado com sucesso!' : 'Reserva de espaço removida (ingresso sem espaço reservado).');
    }

    /**
     * Implementação do método cancelarTrocar() do diagrama de classes.
     */
    public function cancelarTrocar(Request $request, IngressoReserva $ingresso): RedirectResponse
    {
        $dados = $request->validate([
            'novo_show_id' => ['nullable', 'exists:shows,id'],
            'novo_espaco_id' => ['nullable', 'exists:espacos,id'],
        ]);

        $novoShowId = ! empty($dados['novo_show_id']) ? (int) $dados['novo_show_id'] : null;
        $novoEspacoId = ! empty($dados['novo_espaco_id']) ? (int) $dados['novo_espaco_id'] : null;

        try {
            $ok = $ingresso->cancelarTrocar($novoShowId, $novoEspacoId);
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        if (! $ok) {
            return redirect()->back()->with('error', 'Não é possível cancelar ou trocar um ingresso já utilizado ou cancelado.');
        }

        $mensagem = ($novoShowId === null && $novoEspacoId === null)
            ? 'Ingresso cancelado e espaço liberado com sucesso!'
            : 'Troca de show/espaço realizada com sucesso!';

        return redirect()->back()->with('success', $mensagem);
    }

    /**
     * Implementação do método gerarIngresso() do diagrama de classes.
     */
    public function gerarQr(IngressoReserva $ingresso): RedirectResponse
    {
        $ingresso->gerarIngresso();

        return redirect()
            ->route('ingressos.show', $ingresso)
            ->with('success', 'QR Code do ingresso gerado/confirmado com sucesso!');
    }

    /**
     * Relatórios e métricas de ingressos do diagrama:
     * calcularProporcaoVIP, calcularMediaComediante e gerarListaConvidados.
     */
    public function relatorios(Request $request): View
    {
        $dados = $request->validate(
            [
                'data_inicio' => ['nullable', 'date'],
                'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
                'comediante_id' => ['nullable', 'exists:usuarios,id'],
                'show_id' => ['nullable', 'exists:shows,id'],
            ],
            [
                'data_fim.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
            ]
        );

        $dataInicio = $dados['data_inicio'] ?? now()->subMonth()->toDateString();
        $dataFim = $dados['data_fim'] ?? now()->toDateString();

        $shows = Show::orderByDesc('data_hora')->get();
        $comediantes = Usuario::where('tipo_perfil', TipoPerfil::COMEDIANTE->value)
            ->orderBy('nome')
            ->get();

        $comedianteId = ! empty($dados['comediante_id'])
            ? (int) $dados['comediante_id']
            : ($comediantes->first()?->id);

        $showId = ! empty($dados['show_id'])
            ? (int) $dados['show_id']
            : ($shows->first()?->id);

        $proporcaoVip = IngressoReserva::calcularProporcaoVIP($dataInicio, $dataFim);
        $mediaComediante = $comedianteId ? IngressoReserva::calcularMediaComediante($comedianteId) : null;
        $listaConvidados = $showId ? IngressoReserva::gerarListaConvidados($showId) : collect();
        $showSelecionado = $showId ? $shows->firstWhere('id', $showId) : null;

        return view('ingressos.relatorios', compact(
            'dataInicio',
            'dataFim',
            'shows',
            'comediantes',
            'comedianteId',
            'showId',
            'showSelecionado',
            'proporcaoVip',
            'mediaComediante',
            'listaConvidados'
        ));
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'usuarios' => Usuario::orderBy('nome')->get(),
            'shows' => Show::orderByDesc('data_hora')->get(),
            'espacos' => Espaco::orderBy('tipo')->orderBy('numero')->get(),
            'tipos' => TipoIngresso::cases(),
            'statuses' => StatusIngresso::cases(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validarIngresso(Request $request): array
    {
        return $request->validate(
            [
                'usuario_id' => ['required', 'exists:usuarios,id'],
                'show_id' => ['required', 'exists:shows,id'],
                'espaco_id' => ['nullable', 'exists:espacos,id'],
                'tipo_ingresso' => ['required', Rule::enum(TipoIngresso::class)],
                'valor' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
                'qr_code' => ['nullable', 'string', 'max:255'],
                'status' => ['required', Rule::enum(StatusIngresso::class)],
                'data_reserva' => ['required', 'date'],
                'expira_em' => ['nullable', 'date', 'after_or_equal:data_reserva'],
            ],
            [
                'required' => 'O campo :attribute é obrigatório.',
                'exists' => 'O :attribute selecionado não foi encontrado.',
                'numeric' => 'O campo :attribute deve ser um valor numérico.',
                'min' => 'O campo :attribute não pode ser negativo.',
                'date' => 'Informe uma data válida para :attribute.',
                'expira_em.after_or_equal' => 'A data de expiração deve ser igual ou posterior à data da reserva.',
                'max' => 'O campo :attribute excedeu o limite de caracteres.',
            ],
            [
                'usuario_id' => 'usuário',
                'show_id' => 'show',
                'espaco_id' => 'espaço',
                'tipo_ingresso' => 'tipo de ingresso',
                'valor' => 'valor',
                'qr_code' => 'QR Code',
                'status' => 'status',
                'data_reserva' => 'data da reserva',
                'expira_em' => 'data de expiração',
            ]
        );
    }
}
