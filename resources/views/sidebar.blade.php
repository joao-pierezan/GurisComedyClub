<nav class="navbar navbar-expand-lg border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-uppercase" href="{{ route('home') }}">Guris Comedy Club</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="nav">
            <ul class="navbar-nav gap-1 small me-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Início</a></li>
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