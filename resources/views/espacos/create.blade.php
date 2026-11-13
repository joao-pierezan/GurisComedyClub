<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Espaço — Guris Comedy Club</title>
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
            <a href="{{ route('espacos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Espaços</a>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1" style="max-width: 650px;">
        <h1 class="h3 secao-titulo mb-4">Cadastrar Novo Espaço</h1>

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
            <form action="{{ route('espacos.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label text-secondary">Tipo de Espaço</label>
                    <select name="tipo" class="form-select" required>
                        <option value="">Selecione...</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->value }}" {{ old('tipo') === $tipo->value ? 'selected' : '' }}>
                                {{ $tipo->value }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text text-secondary small">Mesas recebem nomes de humoristas; Camarotes recebem grandes lendas da comédia.</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Número</label>
                        <input type="number" name="numero" class="form-control" min="1" value="{{ old('numero') }}" placeholder="Ex: 1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary">Capacidade (lugares)</label>
                        <input type="number" name="capacidade" class="form-control" min="1" value="{{ old('capacidade') }}" placeholder="Ex: 4" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary">Nome do Humorista (Homenagem)</label>
                    <input type="text" name="descricao" list="sugestoes-humoristas" class="form-control" value="{{ old('descricao') }}" placeholder="Digite ou selecione um humorista..." required>
                    <datalist id="sugestoes-humoristas">
                        <!-- Lendas (Camarotes) -->
                        <option value="Camarote Chico Anysio">
                        <option value="Camarote Jô Soares">
                        <option value="Camarote Golias">
                        <option value="Camarote Mussum">
                        <option value="Camarote Paulo Gustavo">
                        <option value="Camarote Dercy Gonçalves">
                        <!-- Stand-up (Mesas) -->
                        <option value="Mesa Afonso Padilha">
                        <option value="Mesa Thiago Ventura">
                        <option value="Mesa Rodrigo Marques">
                        <option value="Mesa Dihh Lopes">
                        <option value="Mesa Márcio Donato">
                        <option value="Mesa Bruna Louise">
                        <option value="Mesa Fábio Rabin">
                        <option value="Mesa Maurício Meirelles">
                        <option value="Mesa Rafinha Bastos">
                        <option value="Mesa Danilo Gentili">
                    </datalist>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-ouro px-4">Salvar Espaço</button>
                    <a href="{{ route('espacos.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

    <footer class="py-3 text-center small text-secondary border-top mt-auto">
        &copy; {{ date('Y') }} Guris Comedy Club — Todos os direitos reservados.
    </footer>
</body>
</html>
