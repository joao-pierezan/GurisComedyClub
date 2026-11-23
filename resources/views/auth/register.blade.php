<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar-se — Guris Comedy Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg: #12100e; --card: #1c1815; --borda: #362f29; --ouro: #c59b27; }
        body { background-color: var(--bg); color: #ede8e0; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 1.5rem 0; }
        .card-taverna { background-color: var(--card); border: 1px solid var(--borda); width: 100%; max-width: 680px; }
        .navbar-brand { font-family: Georgia, serif; color: var(--ouro) !important; }
        .secao-titulo { font-family: Georgia, serif; border-left: 4px solid var(--ouro); padding-left: .8rem; }
        .form-control { background-color: var(--bg); border-color: var(--borda); color: #ede8e0; }
        .form-control:focus { background-color: var(--bg); border-color: var(--ouro); color: #ede8e0; box-shadow: none; }
        .btn-ouro { background-color: var(--ouro); color: #12100e; font-weight: 600; }
        .btn-ouro:hover { background-color: #dfb43b; color: #12100e; }
        .link-ouro { color: var(--ouro); }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card card-taverna p-4 shadow-lg">
            <div class="text-center mb-3">
                <h3 class="navbar-brand fw-bold text-uppercase fs-3">Guris Comedy Club</h3>
            </div>
            <h1 class="h5 secao-titulo mb-1">Criar conta</h1>
            <p class="small text-secondary mb-4">Preencha seus dados para se cadastrar.</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" novalidate>
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label for="nome" class="form-label text-secondary small">Nome completo *</label>
                        <input type="text" name="nome" id="nome" maxlength="150" autocomplete="name"
                               class="form-control @error('nome') is-invalid @enderror"
                               value="{{ old('nome') }}" required autofocus>
                    </div>
                    <div class="col-md-4">
                        <label for="data_nascimento" class="form-label text-secondary small">Data de nascimento *</label>
                        <input type="date" name="data_nascimento" id="data_nascimento" max="{{ date('Y-m-d') }}" autocomplete="bday"
                               class="form-control @error('data_nascimento') is-invalid @enderror"
                               value="{{ old('data_nascimento') }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="numero_identificacao" class="form-label text-secondary small">Número de identificação *</label>
                        <input type="text" name="numero_identificacao" id="numero_identificacao" maxlength="30"
                               class="form-control @error('numero_identificacao') is-invalid @enderror"
                               value="{{ old('numero_identificacao') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="telefone" class="form-label text-secondary small">Telefone *</label>
                        <input type="tel" name="telefone" id="telefone" maxlength="40" autocomplete="tel"
                               class="form-control @error('telefone') is-invalid @enderror"
                               value="{{ old('telefone') }}" required placeholder="(49) 99999-9999">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="endereco" class="form-label text-secondary small">Endereço *</label>
                    <input type="text" name="endereco" id="endereco" maxlength="255" autocomplete="street-address"
                           class="form-control @error('endereco') is-invalid @enderror"
                           value="{{ old('endereco') }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label text-secondary small">E-mail *</label>
                    <input type="email" name="email" id="email" maxlength="150" autocomplete="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required placeholder="exemplo@guris.com">
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label text-secondary small">Senha * (mín. 8 caracteres)</label>
                        <input type="password" name="password" id="password" autocomplete="new-password"
                               class="form-control @error('password') is-invalid @enderror" required>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label text-secondary small">Confirmar senha *</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password"
                               class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-ouro w-100 py-2">Cadastrar-se</button>
            </form>

            <p class="text-center text-secondary small mt-3 mb-0">
                Já tem conta? <a href="{{ route('login') }}" class="link-ouro">Entrar</a>
            </p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
