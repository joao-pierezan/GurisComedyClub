<?php

namespace App\Http\Controllers;

use App\Enums\TipoMensalidade;
use App\Enums\TipoPerfil;
use App\Models\Show;
use App\Models\Usuario;
use App\Models\IngressoReserva;
use App\Models\Espaco;
use App\Models\Plano;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
    public function index()
    {
        $totalShows = Show::count();$totalUsuarios = Usuario::count();
        $totalIngressos = IngressoReserva::count();$totalEspacos = Espaco::count();

        // Pega até 3 shows para exibir na vitrine da página principal
        $proximosShows = Show::orderBy('data_hora', 'asc')->take(3)->get();

        // Planos VIP disponíveis para o usuário logado escolher/trocar
        $planos = Plano::orderBy('valor_mensal')->get();
        $usuario = Auth::user()->load('plano');

        return view('home', compact(
            'totalShows',
            'totalUsuarios',
            'totalIngressos',
            'totalEspacos',
            'proximosShows',
            'planos',
            'usuario'
        ));
    }

    // Usuário logado troca o próprio plano VIP e o tipo de mensalidade
    public function atualizarPlano(Request $request)
    {
        $dados = $request->validate([
            'plano_id' => ['nullable', 'exists:planos,id'],
            'tipo_mensalidade' => ['required', Rule::enum(TipoMensalidade::class)],
        ], [
            'plano_id.exists' => 'O plano selecionado não existe.',
            'tipo_mensalidade.required' => 'Selecione o tipo de mensalidade.',
            'tipo_mensalidade.enum' => 'O tipo de mensalidade selecionado é inválido.',
        ]);

        $usuario = Auth::user();
        $usuario->plano_id = $dados['plano_id'] ?? null;
        $usuario->tipo_mensalidade = $dados['tipo_mensalidade'];

        // Espectador que assina um plano vira sócio; sócio que cancela volta a espectador
        if ($usuario->plano_id && $usuario->tipo_perfil === TipoPerfil::ESPECTADOR->value) {
            $usuario->tipo_perfil = TipoPerfil::SOCIO->value;
        } elseif (! $usuario->plano_id && $usuario->tipo_perfil === TipoPerfil::SOCIO->value) {
            $usuario->tipo_perfil = TipoPerfil::ESPECTADOR->value;
        }

        $usuario->save();

        return redirect()->route('home')->with('success', 'Plano VIP atualizado com sucesso!');
    }
}
