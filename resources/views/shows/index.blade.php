@extends('main')
@section('titulo', 'Shows — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Programação de Shows</h1>
        <p class="small text-secondary mb-0">Gerenciamento de espetáculos, datas, lotação, preços base e line-up de comediantes.</p>
    </div>
    <a href="{{ route('shows.create') }}" class="btn btn-ouro">+ Novo Show</a>
</div>

<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('shows.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-6">
            <input type="text" name="busca" class="form-control" value="{{ request('busca') }}"
                   placeholder="Pesquisar por título, tipo ou comediante...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Todos os status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                        {{ $status->label() }}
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

<div class="card card-taverna p-3 mb-5">
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th>Show / Tipo</th>
                    <th>Data e Hora</th>
                    <th>Comediantes</th>
                    <th>Lotação</th>
                    <th>Preço Base</th>
                    <th>Status</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shows as $show)
                    <tr>
                        <td>
                            <div class="fw-bold titulo-serif fs-6">{{ $show->titulo }}</div>
                            <div class="small text-secondary">{{ $show->tipo }}</div>
                        </td>
                        <td class="small">
                            {{ $show->data_hora->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            @forelse($show->apresentacoes as $apresentacao)
                                <span class="badge bg-dark border border-secondary text-light mb-1">
                                    {{ $apresentacao->comediante->nome ?? 'Comediante' }}
                                </span>
                            @empty
                                <span class="small text-secondary">Sem line-up</span>
                            @endforelse
                        </td>
                        <td class="small">
                            <span class="text-light">{{ $show->ingressos_reservas_count }}</span>
                            <span class="text-secondary">/ {{ $show->limite_pessoas }} lugares</span>
                        </td>
                        <td class="fw-bold texto-ouro">
                            R$ {{ number_format((float) $show->preco_base, 2, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge {{ $show->status->badgeClass() }} text-uppercase">
                                {{ $show->status->label() }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('shows.show', $show) }}" class="btn btn-outline-info btn-sm">Detalhes</a>
                            <a href="{{ route('shows.edit', $show) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                            <form action="{{ route('shows.destroy', $show) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Deseja excluir este show? As apresentações e reservas associadas também serão removidas.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Excluir</button>
                            </form>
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
@stop
