<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPerfil
{
    public function handle(Request $request, Closure $next, string ...$perfis): Response
    {
        $usuario = $request->user();

        if (! $usuario) {
            return redirect()->route('login');
        }

        $perfilUsuario = strtoupper((string) $usuario->tipo_perfil);
        $perfisPermitidos = array_map('strtoupper', $perfis);

        if (! in_array($perfilUsuario, $perfisPermitidos, true)) {
            abort(403, 'Você não tem permissão para acessar esta área.');
        }

        return $next($request);
    }
}
