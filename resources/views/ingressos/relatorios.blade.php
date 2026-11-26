@extends('main')
@section('titulo', 'Relatórios de Ingressos — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Relatórios de Ingressos</h1>
        <p class="small text-secondary mb-0">
            Proporção VIP, média por comediante e lista de convidados.
        </p>
    </div>
    <a href="{{ route('ingressos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Ingressos</a>
</div>

{{-- Filtros --}}
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('ingressos.relatorios') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label for="data_inicio" class="form-label text-secondary small">Data Inicial</label>
            <input type="date" id="data_inicio" name="data_inicio" class="form-control" value="{{ $dataInicio }}">
        </div>
        <div class="col-md-2">
            <label for="data_fim" class="form-label text-secondary small">Data Final</label>
            <input type="date" id="data_fim" name="data_fim" class="form-control" value="{{ $dataFim }}">
        </div>
        <div class="col-md-3">
            <label for="comediante_id" class="form-label text-secondary small">Comediante</label>
            <select id="comediante_id" name="comediante_id" class="form-select">
                <option value="">Selecione...</option>
                @foreach($comediantes as $comediante)
                    <option value="{{ $comediante->id }}" @selected($comedianteId == $comediante->id)>
                        {{ $comediante->nome }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="show_id" class="form-label text-secondary small">Show (Lista de Convidados)</label>
            <select id="show_id" name="show_id" class="form-select">
                <option value="">Selecione...</option>
                @foreach($shows as $show)
                    <option value="{{ $show->id }}" @selected($showId == $show->id)>
                        {{ $show->titulo }} — {{ $show->data_hora->format('d/m/Y') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-ouro w-100">Gerar</button>
        </div>
    </form>
</div>

{{-- Proporção VIP --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-taverna p-3 h-100" style="border-top: 3px solid var(--ouro);">
            <div class="small text-secondary text-uppercase">Total de Ingressos (Período)</div>
            <div class="fs-4 fw-bold texto-ouro mt-1">{{ $proporcaoVip['total'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-taverna p-3 h-100">
            <div class="small text-secondary text-uppercase">Ingressos VIP / VIP Plus</div>
            <div class="fs-4 fw-bold text-info mt-1">{{ $proporcaoVip['vip'] ?? 0 }}</div>
            <div class="small text-secondary">
                @if(($proporcaoVip['total'] ?? 0) > 0)
                    {{ number_format((($proporcaoVip['vip'] ?? 0) / $proporcaoVip['total']) * 100, 1) }}% do total
                @else
                    —
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-taverna p-3 h-100">
            <div class="small text-secondary text-uppercase">Ingressos Comuns</div>
            <div class="fs-4 fw-bold text-light mt-1">{{ $proporcaoVip['comum'] ?? 0 }}</div>
            <div class="small text-secondary">
                @if(($proporcaoVip['total'] ?? 0) > 0)
                    {{ number_format((($proporcaoVip['comum'] ?? 0) / $proporcaoVip['total']) * 100, 1) }}% do total
                @else
                    —
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Média por Comediante --}}
@if($mediaComediante !== null)
    <div class="card card-taverna p-4 mb-4">
        <h2 class="h5 titulo-serif texto-ouro mb-3">Média de Ingressos por Comediante</h2>
        <p class="small text-secondary mb-2">
            Resultado de <code>calcularMediaComediante</code> para o comediante selecionado.
        </p>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card card-taverna p-3">
                    <div class="small text-secondary text-uppercase">Média de Ingressos/Show</div>
                    <div class="fs-4 fw-bold texto-ouro mt-1">{{ number_format($mediaComediante['media'] ?? 0, 1, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-taverna p-3">
                    <div class="small text-secondary text-uppercase">Total de Shows</div>
                    <div class="fs-4 fw-bold text-light mt-1">{{ $mediaComediante['total_shows'] ?? 0 }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-taverna p-3">
                    <div class="small text-secondary text-uppercase">Total de Ingressos</div>
                    <div class="fs-4 fw-bold text-light mt-1">{{ $mediaComediante['total_ingressos'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- Lista de Convidados --}}
@if($showSelecionado)
    <div class="card card-taverna p-4 mb-5">
        <h2 class="h5 titulo-serif texto-ouro mb-3">
            Lista de Convidados — {{ $showSelecionado->titulo }}
        </h2>
        <p class="small text-secondary mb-2">
            Resultado de <code>gerarListaConvidados</code> para o show selecionado
            ({{ $showSelecionado->data_hora->format('d/m/Y H:i') }}).
        </p>
        <div class="table-responsive">
            <table class="table table-taverna table-hover align-middle mb-0">
                <thead>
                    <tr class="texto-ouro small text-uppercase">
                        <th>#</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Tipo</th>
                        <th>Espaço</th>
                        <th>Status</th>
                        <th>QR Code</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($listaConvidados as $convidado)
                        <tr>
                            <td>#{{ $convidado->id }}</td>
                            <td class="fw-bold">{{ $convidado->usuario->nome ?? 'Removido' }}</td>
                            <td class="small text-secondary">{{ $convidado->usuario->email ?? '' }}</td>
                            <td>
                                <span class="badge {{ $convidado->tipo_ingresso->badgeClass() }}">
                                    {{ $convidado->tipo_ingresso->label() }}
                                </span>
                            </td>
                            <td class="small text-secondary">
                                {{ $convidado->espaco ? ($convidado->espaco->tipo->value . ' #' . $convidado->espaco->numero) : '—' }}
                            </td>
                            <td>
                                <span class="badge {{ $convidado->status->badgeClass() }} text-uppercase">
                                    {{ $convidado->status->label() }}
                                </span>
                            </td>
                            <td class="small text-secondary text-truncate" style="max-width: 120px;">
                                {{ $convidado->qr_code ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-3">Nenhum convidado encontrado para este show.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@stop
