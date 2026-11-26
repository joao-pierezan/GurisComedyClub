@extends('main')
@section('titulo', 'Pagamentos — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Controle Financeiro & Pagamentos</h1>
        <p class="small text-secondary mb-0">Registros de entradas de bilheteria, mensalidades, reembolsos e emissão de Notas Fiscais.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pagamentos.relatorio') }}" class="btn btn-outline-warning">Relatório de Vendas</a>
        <a href="{{ route('pagamentos.create') }}" class="btn btn-ouro">+ Novo Pagamento</a>
    </div>
</div>

@if(session('sucesso'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('sucesso') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('pagamentos.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="text" name="busca" class="form-control" value="{{ request('busca') }}"
                   placeholder="Pesquisar por cliente ou nº da NF...">
        </div>
        <div class="col-md-2">
            <select name="origem" class="form-select">
                <option value="">Todas origens</option>
                @foreach($origens as $origem)
                    <option value="{{ $origem->value }}" @selected(request('origem') === $origem->value)>
                        {{ $origem->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="metodo_pagamento" class="form-select">
                <option value="">Todos métodos</option>
                @foreach($metodos as $metodo)
                    <option value="{{ $metodo->value }}" @selected(request('metodo_pagamento') === $metodo->value)>
                        {{ $metodo->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Todos status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Pesquisar</button>
            @if(request('busca') || request('status') || request('origem') || request('metodo_pagamento'))
                <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
            @endif
        </div>
    </form>
</div>

<div class="card card-taverna p-3 mb-5">
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th>Cliente / Usuário</th>
                    <th>Origem / Ref.</th>
                    <th>Método</th>
                    <th>Valor</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th>Nota Fiscal</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pagamentos as $pagamento)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $pagamento->usuario->nome ?? 'Usuário removido' }}</div>
                            <div class="small text-secondary">{{ $pagamento->usuario->email ?? '' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary text-uppercase">
                                {{ $pagamento->origem->label() }}
                            </span>
                            <div class="small text-secondary mt-1">
                                @if($pagamento->origem === \App\Enums\OrigemPagamento::MENSALIDADE && $pagamento->plano)
                                    Plano: {{ $pagamento->plano->nome }}
                                @elseif($pagamento->ingresso_reserva_id)
                                    Reserva #{{ $pagamento->ingresso_reserva_id }}
                                    @if($pagamento->ingressoReserva?->show)
                                        ({{ $pagamento->ingressoReserva->show->titulo }})
                                    @endif
                                @else
                                    —
                                @endif
                            </div>
                        </td>
                        <td class="small">{{ $pagamento->metodo_pagamento->label() }}</td>
                        <td class="fw-bold texto-ouro">R$ {{ number_format((float) $pagamento->valor, 2, ',', '.') }}</td>
                        <td class="small text-secondary">
                            {{ $pagamento->data_pagamento ? $pagamento->data_pagamento->format('d/m/Y H:i') : '—' }}
                        </td>
                        <td>
                            <span class="badge {{ $pagamento->status->badgeClass() }} text-uppercase">
                                {{ $pagamento->status->label() }}
                            </span>
                        </td>
                        <td class="small">
                            @if($pagamento->numero_nf)
                                <span class="text-light">NF: {{ $pagamento->numero_nf }}</span>
                                @if($pagamento->link_nf)
                                    <br><a href="{{ $pagamento->link_nf }}" target="_blank" rel="noopener noreferrer" class="texto-ouro text-decoration-none">Abrir PDF</a>
                                @endif
                            @else
                                <span class="text-secondary">Não emitida</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pagamentos.show', $pagamento) }}" class="btn btn-outline-info btn-sm">Ver</a>
                            @if($pagamento->status === \App\Enums\StatusPagamento::PAGO)
                                <form action="{{ route('pagamentos.reembolso', $pagamento) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Confirmar o reembolso deste pagamento?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm text-light">Reembolsar</button>
                                </form>
                            @endif
                            <a href="{{ route('pagamentos.edit', $pagamento) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                            <form action="{{ route('pagamentos.destroy', $pagamento) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Deseja excluir este registro de pagamento?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">Nenhum pagamento registrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
