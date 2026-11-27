<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Acesso Negado | Guris Comedy Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #12100e;
            --card: #1c1815;
            --borda: #362f29;
            --ouro: #c59b27;
        }
        body {
            background-color: var(--bg);
            color: #ede8e0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .titulo-serif {
            font-family: Georgia, serif;
        }
        .texto-ouro {
            color: var(--ouro) !important;
        }
        .card-taverna {
            background-color: var(--card);
            border: 1px solid var(--borda);
            max-width: 540px;
            width: 100%;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.55);
        }
        .codigo-erro {
            font-family: Georgia, serif;
            font-size: 4.5rem;
            line-height: 1;
            color: var(--ouro);
            letter-spacing: 2px;
        }
        .btn-ouro {
            background-color: var(--ouro);
            color: #12100e;
            font-weight: 600;
            border: none;
        }
        .btn-ouro:hover {
            background-color: #dfb43b;
            color: #12100e;
        }
    </style>
</head>
<body>
    <div class="card card-taverna p-4 p-md-5 text-center rounded-3">
        <div class="mb-2 text-uppercase small texto-ouro fw-semibold">Guris Comedy Club</div>
        <div class="codigo-erro mb-3">403</div>
        <h1 class="h3 titulo-serif mb-3">Acesso Negado</h1>

        <p class="text-secondary mb-4">
            {{ $exception->getMessage() ?: 'Você não tem permissão para acessar esta área do clube.' }}
        </p>

        @auth
            <div class="mb-4">
                <span class="badge bg-dark border border-secondary text-secondary px-3 py-2">
                    Perfil atual: <strong class="texto-ouro">{{ strtoupper(auth()->user()->tipo_perfil ?? 'N/A') }}</strong>
                </span>
            </div>
        @endauth

        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
            <button type="button" onclick="history.back()" class="btn btn-outline-secondary text-light px-4">
                Voltar
            </button>
            <a href="{{ route('home') }}" class="btn btn-ouro px-4">
                Ir para o Início
            </a>
        </div>
    </div>
</body>
</html>
