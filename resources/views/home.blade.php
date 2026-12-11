<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guris Comedy Club — Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg: #12100e; --card: #1c1815; --borda: #362f29; --ouro: #c59b27; --vinho: #7a1c1c; }
        body { background-color: var(--bg); color: #ede8e0; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar, footer { background-color: var(--card) !important; border-color: var(--borda) !important; }
        .navbar-brand, .titulo-serif { font-family: Georgia, serif; }
        .navbar-brand, .texto-ouro { color: var(--ouro) !important; }
        .nav-link:hover, .nav-link.active { color: var(--ouro) !important; background: #26211d; border-radius: 4px; }
        .hero {
            background: linear-gradient(90deg, rgba(18,16,14,.95) 35%, rgba(18,16,14,.65)),
                        url('https://images.unsplash.com/photo-1585699324551-f6c309eedeca?auto=format&fit=crop&w=1600&q=80') center/cover;
            border-bottom: 1px solid var(--borda);
        }
        .secao-titulo { font-family: Georgia, serif; border-left: 4px solid var(--ouro); padding-left: .8rem; }
        .card-taverna { background-color: var(--card); border: 1px solid var(--borda); transition: .2s; }
        .card-taverna:hover { border-color: var(--ouro); transform: translateY(-2px); }
        .kpi-card { border-top: 3px solid var(--ouro); }
        .btn-ouro { background-color: var(--ouro); color: #12100e; font-weight: 600; }
        .btn-ouro:hover { background-color: #dfb43b; color: #12100e; }
        .card-img-modulo { height: 105px; object-fit: cover; filter: brightness(.55) sepia(.2); border-bottom: 1px solid var(--borda); }
        .card-img-show { height: 160px; object-fit: cover; filter: brightness(.75); border-bottom: 1px solid var(--borda); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase" href="{{ route('home') }}">Guris Comedy Club</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="nav">
                <ul class="navbar-nav gap-1 small">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/shows') }}">Shows</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/apresentacoes') }}">Apresentações</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/ingressos') }}">Ingressos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('espacos.index') }}">Espaços</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/planos') }}">Planos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/usuario') }}">Usuário</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pagamentos.index') }}">Pagamentos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/portarias') }}">Portaria</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/comentarios') }}">Comentários</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('produtos.index') }}">Cardápio</a></li>
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <section class="hero py-5 mb-4">
        <div class="container py-2">
            <span class="badge text-uppercase px-3 py-2 mb-3" style="background: var(--vinho);">Backstage & Administração</span>
            <h1 class="display-5 titulo-serif mb-3">O palco está pronto. <span class="texto-ouro">A casa é sua.</span></h1>
            <p class="lead text-secondary mb-4" style="max-width: 580px;">
                Controle espetáculos, mapa de mesas, clube de sócios, bilheteria e leitura de acesso em um só lugar.
            </p>
            <div class="d-flex gap-2">
                <a href="{{ url('/shows') }}" class="btn btn-ouro px-4">Gerenciar Shows</a>
                <a href="{{ url('/ingressos') }}" class="btn btn-outline-secondary text-light px-4">Reservas & Ingressos</a>
            </div>
        </div>
    </section>

    <main class="container my-4 flex-grow-1">
        <!-- KPIs -->
        <div class="row g-3 mb-5">
            @foreach([
                ['valor' => $totalShows ?? 0, 'label' => 'Shows na Programação'],
                ['valor' => $totalIngressos ?? 0, 'label' => 'Ingressos & Reservas'],
                ['valor' => $totalEspacos ?? 0, 'label' => 'Mesas & Camarotes'],
                ['valor' => $totalUsuarios ?? 0, 'label' => 'Usuários & Sócios'],
            ] as $kpi)
                <div class="col-6 col-md-3">
                    <div class="card card-taverna kpi-card h-100 p-3">
                        <div class="fs-2 titulo-serif texto-ouro">{{ $kpi['valor'] }}</div>
                        <div class="small text-uppercase text-secondary">{{ $kpi['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Meu Plano VIP (usuário logado escolhe/troca o próprio plano) -->
        <h2 class="h4 secao-titulo mb-1">Meu Plano VIP</h2>
        <p class="small text-secondary mb-4">Escolha ou troque seu plano de sócio e a forma de cobrança.</p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card card-taverna p-4 mb-5">
            <div class="mb-3 small">
                <span class="text-secondary">Plano atual:</span>
                <span class="badge bg-dark border border-secondary texto-ouro text-uppercase">{{ $usuario->plano->nome ?? 'Nenhum' }}</span>
                <span class="text-secondary ms-3">Cobrança:</span>
                <span class="text-light">{{ \App\Enums\TipoMensalidade::tryFrom((string) $usuario->tipo_mensalidade)?->label() ?? '—' }}</span>
                <span class="text-secondary ms-3">Status:</span>
                <span class="badge {{ $usuario->status_mensalidade == 'ATIVO' ? 'bg-success text-dark' : 'bg-secondary text-light' }}">{{ $usuario->status_mensalidade ?? 'N/A' }}</span>
            </div>

            <form action="{{ route('meu-plano.update') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                @method('PUT')
                <div class="col-md-5">
                    <label for="plano_id" class="form-label text-secondary">Plano VIP</label>
                    <select name="plano_id" id="plano_id" class="form-select">
                        <option value="">Sem plano (cancelar)</option>
                        @foreach($planos as $plano)
                            <option value="{{ $plano->id }}" {{ old('plano_id', $usuario->plano_id) == $plano->id ? 'selected' : '' }}>
                                {{ $plano->nome }} — R$ {{ number_format($plano->valor_mensal, 2, ',', '.') }}/mês{{ $plano->permite_camarote ? ' (camarote)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tipo_mensalidade" class="form-label text-secondary">Tipo de Mensalidade</label>
                    <select name="tipo_mensalidade" id="tipo_mensalidade" class="form-select" required>
                        @foreach(\App\Enums\TipoMensalidade::cases() as $tipo)
                            <option value="{{ $tipo->value }}" {{ old('tipo_mensalidade', $usuario->tipo_mensalidade ?? 'MENSAL') == $tipo->value ? 'selected' : '' }}>{{ $tipo->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-ouro w-100">Salvar Plano</button>
                </div>
            </form>
        </div>

        <!-- Cartaz da Casa -->
        @if(isset($proximosShows) && $proximosShows->count() > 0)
            <h2 class="h4 secao-titulo mb-1">Cartaz da Casa</h2>
            <p class="small text-secondary mb-4">Próximos espetáculos registrados no sistema.</p>
            <div class="row g-4 mb-5">
                @php $imgs = ['1516280440614-37939bbacd81', '1527224857830-43a7acc85260', '1514525253161-7a46d19cd819']; @endphp
                @foreach($proximosShows as $i => $show)
                    <div class="col-md-4">
                        <div class="card card-taverna h-100">
                            <img src="https://images.unsplash.com/photo-{{ $imgs[$i % 3] }}?auto=format&fit=crop&w=800&q=80" class="card-img-top card-img-show" alt="Show">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <span class="badge bg-dark border border-secondary texto-ouro text-uppercase mb-2">{{ $show->status->value ?? $show->status }}</span>
                                    <h5 class="card-title titulo-serif">{{ $show->titulo }}</h5>
                                    <p class="small text-secondary mb-3">
                                        Data: {{ \Carbon\Carbon::parse($show->data_hora)->format('d/m/Y \à\s H:i') }}<br>
                                        Ingresso Base: R$ {{ number_format($show->preco_base, 2, ',', '.') }}
                                    </p>
                                </div>
                                <a href="{{ url('/shows') }}" class="btn btn-outline-secondary text-light btn-sm w-100">Gerenciar Espetáculo</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Módulos (8 CRUDs) -->
        <h2 class="h4 secao-titulo mb-1">Módulos de Gestão</h2>
        <p class="small text-secondary mb-4">Acesse cada setor operacional do Guris Comedy Club.</p>
        <div class="row g-4">
            @php
                $modulos = [
                    ['Shows', 'Noites de comédia, datas, horários e preço base.', '/shows', 'Acessar Shows', '1585699324551-f6c309eedeca'],
                    ['Apresentações', 'Escalação de comediantes e tempo de palco.', '/apresentacoes', 'Acessar Line-up', '1525268771113-32d9e9021a97'],
                    ['Ingressos & Reservas', 'Bilhetes, reservas de sócios e QR Codes.', '/ingressos', 'Acessar Bilheteria', '1514525253161-7a46d19cd819'],
                    ['Espaços', 'Mesas comuns, mesas VIP e camarotes do salão.', '/espacos', 'Acessar Salão', '1514933651103-005eec06c04b'],
                    ['Planos de Sócios', 'Assinaturas mensais e benefícios VIP.', '/planos', 'Acessar Planos', '1572116469696-31de0f17cc34'],
                    ['Usuários', 'Espectadores, sócios, comediantes e equipe.', '/usuarios', 'Acessar Usuários', '1511671782779-c97d3d27a1d4'],
                    ['Pagamentos', 'Financeiro, métodos e emissão de Notas Fiscais.', '/pagamentos', 'Acessar Financeiro', '1556742049-0cfed4f6a45d'],
                    ['Portaria & Acesso', 'Leitura de QR Code do público e camarim.', '/portarias', 'Acessar Portaria', '1508700115892-45ecd05ae2ad'],
                ];
            @endphp
            @foreach($modulos as [$titulo, $desc, $link, $btn, $img])
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-taverna h-100">
                        <img src="https://images.unsplash.com/photo-{{ $img }}?auto=format&fit=crop&w=600&q=80" class="card-img-top card-img-modulo" alt="{{ $titulo }}">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="titulo-serif texto-ouro fs-5">{{ $titulo }}</h5>
                                <p class="small text-secondary">{{ $desc }}</p>
                            </div>
                            <a href="{{ url($link) }}" class="btn btn-ouro btn-sm mt-2">{{ $btn }}</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <footer class="py-3 text-center small text-secondary border-top mt-auto">
        &copy; {{ date('Y') }} Guris Comedy Club — Todos os direitos reservados.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
