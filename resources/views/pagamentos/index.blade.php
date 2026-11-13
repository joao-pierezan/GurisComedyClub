<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamentos — Guris Comedy Club</title>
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('espacos.index') }}">Espaços</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/planos') }}">Planos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/usuarios') }}">Usuários</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('pagamentos.index') }}">Pagamentos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/portarias') }}">Portaria</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 secao-titulo mb-1">Controle Financeiro & Pagamentos</h1>
                <p class="small text-secondary mb-0">Registros de entradas de bilheteria, mensalidades e emissão de Notas Fiscais.</p>
            </div>
            <a href="{{ route('pagamentos.create') }}" class="btn btn-ouro">+ Novo Pagamento</a>
        </div>

        @if(session('sucesso'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('sucesso') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- BARRA DE PESQUISA E FILTROS -->
        <div class="card card-taverna p-3 mb-4">
            <form action="{{ route('pagamentos.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="busca" class="form-control" value="{{ request('busca') }}" placeholder="Pesquisar por cliente ou nº da NF...">
                </div>
                <div class="col-md-3">
                    <select name="origem" class="form-select">
                        <option value="">Todas as origens</option>
                        @foreach($origens as $origem)
                            <option value="{{ $origem->value }}" {{ request('origem') === $origem->value ? 'selected' : '' }}>
                                {{ strtoupper($origem->value) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Todos os status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                                {{ strtoupper($status->value) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-ouro w-100">Pesquisar</button>
                    @if(request('busca') || request('status') || request('origem'))
                        <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card card-taverna p-3">
            <div class="table-responsive">
                <table class="table table-taverna table-hover align-middle mb-0">
                    <thead>
                        <tr class="texto-ouro small text-uppercase">
                            <th>Cliente / Usuário</th>
                            <th>Origem / Ref.</th>
                            <th>Método</th>
                            <th>Valor</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Nota Fiscal</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pagamentos as $pagamento)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $pagamento->usuario->nome ?? 'Usuário removido' }}</div>
                                    <div class="small text-secondary">{{ $pagamento->usuario->email ?? '' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-uppercase">{{ $pagamento->origem }}</span>
                                    <div class="small text-secondary mt-1">
                                        @if($pagamento->origem === 'mensalidade' && $pagamento->plano)
                                            Plano: {{ $pagamento->plano->nome }}
                                        @elseif($pagamento->ingresso_reserva_id)
                                            Reserva #{{ $pagamento->ingresso_reserva_id }}
                                        @else
                                            —
                                        @endif
                                    </div>
                                </td>
                                <td class="text-uppercase small">{{ str_replace('_', ' ', $pagamento->metodo_pagamento) }}</td>
                                <td class="fw-bold texto-ouro">R$ {{ number_format($pagamento->valor, 2, ',', '.') }}</td>
                                <td class="small text-secondary">
                                    {{ $pagamento->data_pagamento ? \Carbon\Carbon::parse($pagamento->data_pagamento)->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td>
                                    @php
                                        $corBadge = match($pagamento->status) {
                                            'pago' => 'bg-success',
                                            'pendente' => 'bg-warning text-dark',
                                            'recusado' => 'bg-danger',
                                            'reembolsado' => 'bg-secondary',
                                            default => 'bg-dark'
                                        };
                                    @endphp
                                    <span class="badge {{ $corBadge }} text-uppercase">{{ $pagamento->status }}</span>
                                </td>
                                <td class="small">
                                    @if($pagamento->numero_nf)
                                        <span class="text-light">NF: {{ $pagamento->numero_nf }}</span>
                                        @if($pagamento->link_nf)
                                            <br><a href="{{ $pagamento->link_nf }}" target="_blank" class="texto-ouro text-decoration-none">Abrir PDF</a>
                                        @endif
                                    @else
                                        <span class="text-secondary">Não emitida</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('pagamentos.edit', $pagamento) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                                    <form action="{{ route('pagamentos.destroy', $pagamento) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir este registro de pagamento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-4">Nenhum pagamento registrado.</td>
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
