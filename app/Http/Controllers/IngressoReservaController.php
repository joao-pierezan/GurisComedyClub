<?php

namespace App\Http\Controllers;

use App\Charts\IngressoChart;
use App\Enums\StatusIngresso;
use App\Enums\TipoIngresso;
use App\Models\Espaco;
use App\Models\IngressoReserva;
use App\Models\Show;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IngressoReservaController extends Controller
{
    public function index(Request $request)
    {
        $query = IngressoReserva::with(['usuario', 'show', 'espaco']);

        if (strtoupper((string) $request->user()->tipo_perfil) === 'ESPECTADOR') {
            $query->where('usuario_id', $request->user()->id);
        }

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function ($q) use ($busca) {
                $q->where('qr_code', 'like', "%{$busca}%")
                  ->orWhereHas('usuario', fn ($u) => $u->where('nome', 'like', "%{$busca}%"))
                  ->orWhereHas('show', fn ($s) => $s->where('titulo', 'like', "%{$busca}%"));
            });
        }

        if ($request->filled('tipo_ingresso')) {
            $query->where('tipo_ingresso', $request->tipo_ingresso);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $ingressos = $query->orderBy('data_reserva', 'desc')->get();
        $tipos = TipoIngresso::cases();
        $statuses = StatusIngresso::cases();

        return view('ingressos.index', compact('ingressos', 'tipos', 'statuses'));
    }

    public function create()
    {
        return view('ingressos.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $dados = $this->validateRequest($request);
        if (strtoupper((string) $request->user()->tipo_perfil) === 'ESPECTADOR') {
            $dados['usuario_id'] = $request->user()->id;
        }
        if (empty($dados['qr_code'])) {
            $dados['qr_code'] = (string) Str::uuid();
        }

        IngressoReserva::create($dados);

        return redirect()->route('ingressos.index')->with('sucesso', 'Ingresso/Reserva cadastrado com sucesso!');
    }

    public function edit(IngressoReserva $ingresso)
    {
        return view('ingressos.edit', array_merge(['ingresso' => $ingresso], $this->formOptions()));
    }

    public function update(Request $request, IngressoReserva $ingresso)
    {
        $dados = $this->validateRequest($request);
        $ingresso->update($dados);

        return redirect()->route('ingressos.index')->with('sucesso', 'Ingresso/Reserva atualizado com sucesso!');
    }

    public function destroy(IngressoReserva $ingresso)
    {
        $ingresso->delete();
        return redirect()->route('ingressos.index')->with('sucesso', 'Ingresso/Reserva removido com sucesso!');
    }

    public function chart(IngressoChart $chart)
    {
        return view('ingressos.chart', ['chart' => $chart->build()]);
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'show_id' => 'required|exists:shows,id',
            'espaco_id' => 'nullable|exists:espacos,id',
            'tipo_ingresso' => ['required', Rule::enum(TipoIngresso::class)],
            'valor' => 'required|numeric|min:0',
            'qr_code' => 'nullable|string|max:255',
            'status' => ['required', Rule::enum(StatusIngresso::class)],
            'data_reserva' => 'required|date',
            'expira_em' => 'nullable|date|after_or_equal:data_reserva',
        ]);
    }

    private function formOptions(): array
    {
        return [
            'usuarios' => Usuario::orderBy('nome')->get(),
            'shows' => Show::orderBy('data_hora', 'desc')->get(),
            'espacos' => Espaco::orderBy('tipo')->orderBy('numero')->get(),
            'tipos' => TipoIngresso::cases(),
            'statuses' => StatusIngresso::cases(),
        ];
    }
}
