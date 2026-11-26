@extends('main')
@section('titulo', 'Ingressos e Reservas — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Ingressos e Reservas</h1>
        <p class="small text-secondary mb-0">Gestão de ingressos, reservas de mesas/camarotes e emissão VIP.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('ingressos.relatorios') }}" class="btn btn-outline-info btn-sm">Relatórios</a>
        <a href="{{ route('ingressos.create') }}" class="btn btn-ouro">+ Novo Ingresso</a>
    </div>
</div>

{{-- Filtros --}}
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('ingressos.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-3">
            <input type="text" name="busca" class="form-control" value="{{ request('busca') }}"
                   placeholder="Pesquisar por QR, nome ou e-mail...">
        </div>
        <div class="col-md-3">
            <select name="show_id" class="form-select">
                <option value="">Todos os shows</option>
                @foreach($shows as $show)
                    <option value="{{ $show->id }}" @selected(request('show_id') == $show->id)>
                        {{ $show->titulo }} — {{ $show->data_hora->format('d/m/Y') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="tipo_ingresso" class="form-select">
                <option value="">Todos os tipos</option>
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo->value }}" @selected(request('tipo_ingresso') === $tipo->value)>
                        {{ $tipo->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Todos os status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Filtrar</button>
            @if(request('busca') || request('show_id') || request('tipo_ingresso') || request('status'))
                <a href="{{ route('ingressos.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
            @endif
        </div>
    </form>
</div>

{{-- Emissão VIP rápida --}}
<div class="card card-taverna p-3 mb-4">
    <h2 class="h6 titulo-serif texto-ouro mb-3">Emissão Rápida de Ingresso VIP (Sócios)</h2>
    <form action="{{ route('ingressos.emitirVip') }}" method="POST" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-4">
            <label for="vip_usuario_id" class="form-label text-secondary small">Sócio *</label>
            <select id="vip_usuario_id" name="usuario_id" class="form-select" required>
                <option value="">Selecione o sócio...</option>
                @foreach($socios as $socio)
                    <option value="{{ $socio->id }}">
                        {{ $socio->nome }} — Plano: {{ $socio->plano->nome ?? 'Sem plano' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="vip_show_id" class="form-label text-secondary small">Show *</label>
            <select id="vip_show_id" name="show_id" class="form-select" required>
                <option value="">Selecione o show...</option>
                @foreach($shows as $show)
                    <option value="{{ $show->id }}">{{ $show->titulo }} — {{ $show->data_hora->format('d/m/Y H:i') }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="vip_espaco_id" class="form-label text-secondary small">Espaço (opcional)</label>
            <select id="vip_espaco_id" name="espaco_id" class="form-select">
                <option value="">Sem espaço</option>
                @foreach($espacos as $espaco)
                    <option value="{{ $espaco->id }}">{{ $espaco->tipo->value }} #{{ $espaco->numero }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-ouro w-100">Emitir VIP</button>
        </div>
    </form>
</div>

{{-- Tabela de ingressos --}}
<div class="card card-taverna p-3 mb-5">
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Show</th>
                    <th>Tipo</th>
                    <th>Espaço</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>QR Code</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ingressos as $ingresso)
                    <tr>
                        <td>#{{ $ingresso->id }}</td>
                        <td>
                            <div class="fw-bold">{{ $ingresso->usuario->nome ?? 'Usuário removido' }}</div>
                            <div class="small text-secondary">{{ $ingresso->usuario->email ?? '' }}</div>
                        </td>
                        <td class="small">{{ $ingresso->show->titulo ?? 'Show removido' }}</td>
                        <td>
                            <span class="badge {{ $ingresso->tipo_ingresso->badgeClass() }}">
                                {{ $ingresso->tipo_ingresso->label() }}
                            </span>
                        </td>
                        <td class="small text-secondary">
                            {{ $ingresso->espaco ? ($ingresso->espaco->tipo->value . ' #' . $ingresso->espaco->numero) : '—' }}
                        </td>
                        <td class="fw-bold texto-ouro">
                            R$ {{ number_format((float) $ingresso->valor, 2, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge {{ $ingresso->status->badgeClass() }} text-uppercase">
                                {{ $ingresso->status->label() }}
                            </span>
                        </td>
                        <td class="small text-secondary text-truncate" style="max-width: 120px;">
                            {{ $ingresso->qr_code ?? '—' }}
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('ingressos.show', $ingresso) }}" class="btn btn-outline-info btn-sm">Detalhes</a>
                            <a href="{{ route('ingressos.edit', $ingresso) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                            <form action="{{ route('ingressos.destroy', $ingresso) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Deseja excluir este ingresso/reserva?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-secondary py-4">Nenhum ingresso ou reserva encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
