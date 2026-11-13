<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espaços — Guris Comedy Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
</head>
<body>

    <nav class="navbar navbar-expand-lg border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase" href="{{ route('home') }}">Guris Comedy Club</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse justify-content-end" id="nav">
                <ul class="navbar-nav gap-1 small">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/shows') }}">Shows</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/apresentacoes') }}">Apresentações</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/ingressos') }}">Ingressos</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('espacos.index') }}">Espaços</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/planos') }}">Planos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/usuarios') }}">Usuários</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/pagamentos') }}">Pagamentos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/portarias') }}">Portaria</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 secao-titulo mb-1">Espaços do Salão</h1>
                <p class="small text-secondary mb-0">Mesas e camarotes batizados em homenagem aos grandes nomes da comédia.</p>
            </div>
            <a href="{{ route('espacos.create') }}" class="btn btn-ouro">+ Novo Espaço</a>
        </div>

        @if(session('sucesso'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- BARRA DE PESQUISA E FILTRO -->
        <div class="card card-taverna p-3 mb-4">
            <form action="{{ route('espacos.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="busca" class="form-control" value="{{ request('busca') }}" placeholder="Pesquisar por número ou nome do humorista...">
                </div>
                <div class="col-md-3">
                    <select name="tipo" class="form-select">
                        <option value="">Todos os tipos</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->value }}" {{ request('tipo') === $tipo->value ? 'selected' : '' }}>
                                {{ $tipo->value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-ouro w-100">Pesquisar</button>
                    @if(request('busca') || request('tipo'))
                        <a href="{{ route('espacos.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card card-taverna p-3">
            <div class="table-responsive">
                <table class="table table-taverna table-hover align-middle mb-0">
                    <thead>
                        <tr class="texto-ouro small text-uppercase">
                            <th>Tipo</th>
                            <th>Número</th>
                            <th>Humorista Homenageado</th>
                            <th>Capacidade</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($espacos as $espaco)
                            <tr>
                                <td>
                                    <span class="badge {{ $espaco->tipo->value === 'CAMAROTE' ? 'bg-warning text-dark' : 'bg-dark border border-secondary texto-ouro' }}">
                                        {{ $espaco->tipo->value }}
                                    </span>
                                </td>
                                <td class="fw-bold">#{{ $espaco->numero }}</td>
                                <td class="titulo-serif fs-6 {{ $espaco->tipo->value === 'CAMAROTE' ? 'texto-ouro' : 'text-light' }}">
                                    {{ $espaco->descricao ?? 'Sem nome definido' }}
                                </td>
                                <td class="text-secondary">{{ $espaco->capacidade }} pessoas</td>
                                <td class="text-end">
                                    <a href="{{ route('espacos.edit', $espaco) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                                    <form action="{{ route('espacos.destroy', $espaco) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este espaço?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Nenhum espaço encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="py-3 text-center small text-secondary border-top mt-auto">
        &copy; {{ date('Y') }} Guris Comedy Club — Todos os direitos reservados.
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
