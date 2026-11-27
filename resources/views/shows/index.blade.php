@extends('main')
@section('conteudo')
<main class="container my-5 flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 secao-titulo mb-1">Shows</h1>
            <p class="small text-secondary mb-0">Gerencie a programação de shows do Guris Comedy Club.</p>
        </div>
        @if(strtoupper(auth()->user()->tipo_perfil ?? '') === 'ADMIN')
            <a href="{{ route('shows.create') }}" class="btn btn-ouro">+ Novo Show</a>
        @endif
    </div>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-taverna p-3 mb-4">
        <form action="{{ route('shows.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="busca" class="form-control" value="{{ request('busca') }}" placeholder="Pesquisar por título ou tipo...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Todos os status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                            {{ $status->value }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-ouro w-100">Pesquisar</button>
                @if(request('busca') || request('status'))
                    <a href="{{ route('shows.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card card-taverna p-3">
        <div class="table-responsive">
            <table class="table table-taverna table-hover align-middle mb-0">
                <thead>
                    <tr class="texto-ouro small text-uppercase">
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Data / Hora</th>
                        <th>Limite</th>
                        <th>Preço Base</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shows as $show)
                        <tr>
                            <td class="titulo-serif fs-6 texto-ouro">{{ $show->titulo }}</td>
                            <td>{{ $show->tipo }}</td>
                            <td class="text-secondary">{{ $show->data_hora->format('d/m/Y H:i') }}</td>
                            <td>{{ $show->limite_pessoas }} pessoas</td>
                            <td>R$ {{ number_format((float) $show->preco_base, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $show->status->value === 'AGENDADO' ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                    {{ $show->status->value }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if(strtoupper(auth()->user()->tipo_perfil ?? '') === 'ADMIN')
                                    <a href="{{ route('shows.edit', $show) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                                    <form action="{{ route('shows.destroy', $show) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este show?')">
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
                            <td colspan="7" class="text-center text-secondary py-4">Nenhum show encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@stop
