<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar — Guris Comedy Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg: #12100e; --card: #1c1815; --borda: #362f29; --ouro: #c59b27; }
        body { background-color: var(--bg); color: #ede8e0; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; }
        .card-taverna { background-color: var(--card); border: 1px solid var(--borda); width: 100%; max-width: 420px; }
        .navbar-brand { font-family: Georgia, serif; color: var(--ouro) !important; }
        .secao-titulo { font-family: Georgia, serif; border-left: 4px solid var(--ouro); padding-left: .8rem; }
        .form-control { background-color: var(--bg); border-color: var(--borda); color: #ede8e0; }
        .form-control:focus { background-color: var(--bg); border-color: var(--ouro); color: #ede8e0; box-shadow: none; }
        .btn-ouro { background-color: var(--ouro); color: #12100e; font-weight: 600; }
        .btn-ouro:hover { background-color: #dfb43b; color: #12100e; }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card card-taverna p-4 shadow-lg">
            <div class="text-center mb-4">
                <h3 class="navbar-brand fw-bold text-uppercase fs-3">Guris Comedy Club</h3>
            </div>

            @if(session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label text-secondary small">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="exemplo@guris.com">
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label text-secondary small">Senha</label>
                    <input type="password" name="password" id="password" class="form-control" required placeholder="********">
                </div>
                <button type="submit" class="btn btn-ouro w-100 py-2">Entrar</button>
            </form>

            <p class="text-center text-secondary small mt-3 mb-0">
                Ainda não tem conta? <a href="{{ route('register') }}" style="color: var(--ouro);">Cadastre-se</a>
            </p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
