@extends('main')
@section('titulo', 'Listagem de Portaria')
@section('conteudo')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Listagem de Portaria</h1>
        <p class="small text-secondary mb-0">Gerencie os acessos, entradas e validações da portaria.</p>
    </div>
    <a href="{{ route('portaria.create') }}" class="btn btn-ouro">+ Nova Entrada</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- BARRA DE PESQUISA E FILTRO -->
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('portaria.search') }}" method="POST" class="row g-2 align-items-center">
        @csrf
        <div class="col-md-3">
            <select name="tipo" class="form-select">
                <option value="metodo_leitura" {{ request('tipo') == 'metodo_leitura' ? 'selected' : '' }}>Método de Leitura</option>
                <option value="local_acesso" {{ request('tipo') == 'local_acesso' ? 'selected' : '' }}>Local de Acesso</option>
                <option value="data_hora_acesso" {{ request('tipo') == 'data_hora_acesso' ? 'selected' : '' }}>Data/Hora de Acesso</option>
            </select>
        </div>
        <div class="col-md-6">
            <input type="text" name="valor" value="{{ request('valor') }}" placeholder="Pesquisar..." class="form-control">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Buscar</button>
            @if(request('valor') || request('tipo'))
                <a href="{{ route('portaria.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
            @endif
        </div>
    </form>
</div>

<!-- TABELA DE DADOS -->
<div class="card card-taverna p-3">
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th scope="col">#</th>
                    <th scope="col">Usuário</th>
                    <th scope="col">Reserva de Ingresso</th>
                    <th scope="col">Data/Hora Acesso</th>
                    <th scope="col">Método Leitura</th>
                    <th scope="col">Local Acesso</th>
                    <th scope="col" class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dados as $item)
                    <tr>
                        <th scope="row" class="text-secondary">#{{ $item->id }}</th>
                        <td class="fw-bold text-light">
                            {{ $item->usuario->nome ?? 'Usuário #' . $item->usuario_id }}
                        </td>
                        <td class="text-secondary">
                            {{ $item->ingressoReserva ? 'Reserva #' . $item->ingressoReserva->id : 'Nenhuma' }}
                        </td>
                        <td class="text-secondary">
                            {{ $item->data_hora_acesso ? date('d/m/Y H:i', strtotime($item->data_hora_acesso)) : '-' }}
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary texto-ouro">
                                {{ $item->metodo_leitura }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $item->local_acesso == 'PUBLICO' ? 'bg-primary text-light' : 'bg-warning text-dark' }}">
                                {{ $item->local_acesso }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('portaria.edit', $item->id) }}" class="btn btn-outline-warning btn-sm" title="Editar">Editar</a>
                                <form action="{{ route('portaria.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir">Deletar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Nenhuma entrada encontrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop