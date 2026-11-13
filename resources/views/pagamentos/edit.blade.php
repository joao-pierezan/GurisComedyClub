<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pagamento — Guris Comedy Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg: #12100e; --card: #1c1815; --borda: #362f29; --ouro: #c59b27; }
        body { background-color: var(--bg); color: #ede8e0; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar, footer { background-color: var(--card) !important; border-color: var(--borda) !important; }
        .navbar-brand { font-family: Georgia, serif; color: var(--ouro) !important; }
        .secao-titulo { font-family: Georgia, serif; border-left: 4px solid var(--ouro); padding-left: .8rem; }
        .card-taverna { background-color: var(--card); border: 1px solid var(--borda); }
        .form-control, .form-select { background-color: var(--bg); border-color: var(--borda); color: #ede8e0; }
        .form-control:focus, .form-select:focus { background-color: var(--bg); border-color: var(--ouro); color: #ede8e0; box-shadow: none; }
        .btn-ouro { background-color: var(--ouro); color: #12100e; font-weight: 600; }
        .btn-ouro:hover { background-color: #dfb43b; color: #12100e; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase" href="{{ route('home') }}">Guris Comedy Club</a>
            <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Pagamentos</a>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1" style="max-width: 780px;">
        <h1 class="h3 secao-titulo mb-4">Editar Pagamento #{{ $pagamento->id }}</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card card-taverna p-4">
            <form action="{{ route('pagamentos.update', $pagamento) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Usuário / Cliente *</label>
                        <select name="usuario_id" class="form-select" required>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" {{ old('usuario_id', $pagamento->usuario_id) == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->nome }} ({{ $usuario->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-secondary">Origem do Pagamento *</label>
                        <select name="origem" class="form-select" required>
                            @foreach($origens as $origem)
                                <option value="{{ $origem->value }}" {{ old('origem', $pagamento->origem) === $origem->value ? 'selected' : '' }}>
                                    {{ strtoupper($origem->value) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Ingresso / Reserva (se aplicável)</label>
                        <select name="ingresso_reserva_id" class="form-select">
                            <option value="">Nenhum</option>
                            @foreach($ingressos as $ingresso)
                                <option value="{{ $ingresso->id }}" {{ old('ingresso_reserva_id', $pagamento->ingresso_reserva_id) == $ingresso->id ? 'selected' : '' }}>
                                    Reserva #{{ $ingresso->id }} {{ $ingresso->codigo_qr ? '- ' . $ingresso->codigo_qr : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-secondary">Plano de Sócio (se mensalidade)</label>
                        <select name="plano_id" class="form-select">
                            <option value="">Nenhum</option>
                            @foreach($planos as $plano)
                                <option value="{{ $plano->id }}" {{ old('plano_id', $pagamento->plano_id) == $plano->id ? 'selected' : '' }}>
                                    {{ $plano->nome }} (R$ {{ number_format($plano->valor_mensal, 2, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label text-secondary">Método de Pagamento *</label>
                        <select name="metodo_pagamento" class="form-select" required>
                            @foreach($metodos as $metodo)
                                <option value="{{ $metodo->value }}" {{ old('metodo_pagamento', $pagamento->metodo_pagamento) === $metodo->value ? 'selected' : '' }}>
                                    {{ strtoupper(str_replace('_', ' ', $metodo->value)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-secondary">Valor (R$) *</label>
                        <input type="number" step="0.01" min="0" name="valor" class="form-control" value="{{ old('valor', $pagamento->valor) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-secondary">Status *</label>
                        <select name="status" class="form-select" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}" {{ old('status', $pagamento->status) === $status->value ? 'selected' : '' }}>
                                    {{ strtoupper($status->value) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label text-secondary">Data e Hora</label>
                        <input type="datetime-local" name="data_pagamento" class="form-control"
                               value="{{ old('data_pagamento', $pagamento->data_pagamento ? \Carbon\Carbon::parse($pagamento->data_pagamento)->format('Y-m-d\TH:i') : '') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-secondary">Número da Nota Fiscal</label>
                        <input type="text" name="numero_nf" class="form-control" value="{{ old('numero_nf', $pagamento->numero_nf) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-secondary">Link da Nota Fiscal (URL)</label>
                        <input type="url" name="link_nf" class="form-control" value="{{ old('link_nf', $pagamento->link_nf) }}">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-ouro px-4">Atualizar Pagamento</button>
                    <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

    <footer class="py-3 text-center small text-secondary border-top mt-auto">
        &copy; {{ date('Y') }} Guris Comedy Club — Todos os direitos reservados.
    </footer>
</body>
</html>
