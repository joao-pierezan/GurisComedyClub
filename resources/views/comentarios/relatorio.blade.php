<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h1>{{ $titulo }}</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuário</th>
                <th>Nota</th>
                <th>Comentário</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dados as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->usuario->pluck('nome')->implode(', ') ?: 'Anônimo' }}</td>
                    <td>{{ $item->nota }}/10</td>
                    <td>{{ $item->texto }}</td>
                    <td>{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Nenhum comentário cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>