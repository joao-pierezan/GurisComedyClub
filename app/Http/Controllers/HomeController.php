<?php

namespace App\Http\Controllers;

use App\Models\Show;
use App\Models\Usuario;
use App\Models\IngressoReserva;
use App\Models\Espaco;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalShows = Show::count();$totalUsuarios = Usuario::count();
        $totalIngressos = IngressoReserva::count();$totalEspacos = Espaco::count();

        // Pega até 3 shows para exibir na vitrine da página principal
        $proximosShows = Show::orderBy('data_hora', 'asc')->take(3)->get();

        return view('home', compact(
            'totalShows',
            'totalUsuarios',
            'totalIngressos',
            'totalEspacos',
            'proximosShows'
        ));
    }
}
