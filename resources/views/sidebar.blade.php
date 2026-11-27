
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
     <style>
        :root { --bg: #12100e; --card: #1c1815; --borda: #362f29; --ouro: #c59b27; }
        body { background-color: var(--bg); color: #ede8e0; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar, footer { background-color: var(--card) !important; border-color: var(--borda) !important; }
        .navbar-brand, .titulo-serif { font-family: Georgia, serif; }
        .navbar-brand, .texto-ouro { color: var(--ouro) !important; }
        .nav-link:hover, .nav-link.active { color: var(--ouro) !important; background: #26211d; border-radius: 4px; }
        .secao-titulo { font-family: Georgia, serif; border-left: 4px solid var(--ouro); padding-left: .8rem; }
        .card-taverna { background-color: var(--card); border: 1px solid var(--borda); }
        .form-control, .form-select { background-color: var(--bg); border-color: var(--borda); color: #ede8e0; }
        .form-control:focus, .form-select:focus { background-color: var(--bg); border-color: var(--ouro); color: #ede8e0; box-shadow: none; }
        .btn-ouro { background-color: var(--ouro); color: #12100e; font-weight: 600; }
        .btn-ouro:hover { background-color: #dfb43b; color: #12100e; }
        .table-taverna { --bs-table-bg: var(--card); --bs-table-border-color: var(--borda); }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espaços — Guris Comedy Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <nav class="navbar navbar-expand-lg border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase" href="{{ route('home') }}">Guris Comedy Club</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse justify-content-end" id="nav">
                @php($perfil = strtoupper(auth()->user()->tipo_perfil ?? ''))
                <ul class="navbar-nav gap-1 small">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/shows') }}">Shows</a></li>
                    @if(in_array($perfil, ['ADMIN', 'FUNCIONARIO', 'COMEDIANTE']))
                        <li class="nav-item"><a class="nav-link" href="{{ url('/apresentacoes') }}">Apresentações</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ url('/ingressos') }}">Ingressos</a></li>
                    @if(in_array($perfil, ['ADMIN', 'FUNCIONARIO']))
                        <li class="nav-item"><a class="nav-link" href="{{ route('espacos.index') }}">Espaços</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pagamentos.index') }}">Pagamentos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/portarias') }}">Portaria</a></li>
                    @endif
                    @if($perfil === 'ADMIN')
                        <li class="nav-item"><a class="nav-link" href="{{ url('/planos') }}">Planos</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/usuario') }}">Usuário</a></li>
                    @endif
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Sair</button>
                </form>
            </div>
        </div>
    </nav>