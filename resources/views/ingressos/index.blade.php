@extends('main')
@section('conteudo')
<main class="container my-5 flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 secao-titulo mb-1">Ingressos e Reservas</h1>
            <p class="small text-secondary mb-0">Controle de ingressos emitidos e reservas de mesas/camarotes.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ingressos.chart') }}" class="btn btn-outline-warning">Gráfico</a>
            @if(strtoupper(auth()->user()->tipo_perfil ?? '') === 'ADMIN')
                <a href="{{ route('ingressos.create') }}" class="btn btn-ouro">+ Novo Ingresso</a>
            @endif
        </div>
    </div>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-taverna p-3 mb-4">
        <form action="{{ route('ingressos.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="busca" class="form-control" value="{{ request('busca') }}" placeholder="Pesquisar por usuário, show ou QR...">
            </div>
            <div class="col-md-3">
                <select name="tipo_ingresso" class="form-select">
                    <option value="">Todos os tipos</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->value }}" {{ request('tipo_ingresso') === $tipo->value ? 'selected' : '' }}>
                            {{ strtoupper($tipo->value) }}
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
                @if(request('busca') || request('tipo_ingresso') || request('status'))
                    <a href="{{ route('ingressos.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card card-taverna p-3">
        <div class="table-responsive">
            <table class="table table-taverna table-hover align-middle mb-0">
                <thead>
                    <tr class="texto-ouro small text-uppercase">
                        <th>Usuário</th>
                        <th>Show</th>
                        <th>Espaço</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Reserva</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ingressos as $ingresso)
                        <tr>
                            <td class="titulo-serif fs-6 texto-ouro">{{ $ingresso->usuario->nome ?? '—' }}</td>
                            <td>{{ $ingresso->show->titulo ?? '—' }}</td>
                            <td class="text-secondary">
                                @if($ingresso->espaco)
                                    {{ $ingresso->espaco->tipo->value }} #{{ $ingresso->espaco->numero }}
                                @else
                                    Sem espaço
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-dark border border-secondary texto-ouro">
                                    {{ strtoupper($ingresso->tipo_ingresso->value) }}
                                </span>
                            </td>
                            <td>R$ {{ number_format((float) $ingresso->valor, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ strtoupper($ingresso->status->value) }}
                                </span>
                            </td>
                            <td class="text-secondary small">
                                {{ \Carbon\Carbon::parse($ingresso->data_reserva)->format('d/m/Y H:i') }}
                            </td>
                            <td class="text-end">
                                @if(strtoupper(auth()->user()->tipo_perfil ?? '') === 'ADMIN')
                                    <a href="{{ route('ingressos.edit', $ingresso) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                                    <form action="{{ route('ingressos.destroy', $ingresso) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este ingresso?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Excluir</button>
                                    </form>
                                @else
                                    <span class="text-secondary small">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Nenhum ingresso encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@stop
