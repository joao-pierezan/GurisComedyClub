<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gráfico de Pagamentos — Guris Comedy Club</title>
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-900 text-gray-100">

<div class="container px-4 mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-yellow-500">Gráfico de Pagamentos</h1>
        <a href="{{ route('pagamentos.index') }}" class="px-4 py-2 bg-gray-800 border border-gray-700 rounded hover:bg-gray-700 text-sm">
            Voltar para Pagamentos
        </a>
    </div>

    <div class="p-6 bg-white text-gray-900 rounded shadow">
        {!! $chart->container() !!}
    </div>
</div>

<script src="{{ $chart->cdn() }}"></script>
{{ $chart->script() }}

</body>
</html>
