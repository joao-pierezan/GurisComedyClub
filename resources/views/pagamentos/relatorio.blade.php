@extends('main')
@section('titulo', 'Relatório de Vendas — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Relatório de Vendas</h1>
        <p class="small text-secondary mb-0">
            Consolidado financeiro por período (<code>gerarRelatorioVendas</code>) de
            {{ $relatorio['data_inicio']->format('d/m/Y') }} até {{ $relatorio['data_fim']->format('d/m/Y') }}.
        </p>
    </div>
    <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Pagamentos</a>
</div>

<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('pagamentos.relatorio') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="data_inicio" class="form-label text-secondary small">Data Inicial</label>
            <input type="date" id="data_inicio" name="data_inicio" class="form-control" value="{{ $dataInicio }}" required>
        </div>
        <div class="col-md-4">
            <label for="data_fim" class="form-label text-secondary small">Data Final</label>
            <input type="date" id="data_fim" name="data_fim" class="form-control" value="{{ $dataFim }}" required>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Gerar Relatório</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-taverna p-3 h-100" style="border-top: 3px solid var(--ouro);">
            <div class="small text-secondary text-uppercase">Total Arrecadado (Pagos)</div>
            <div class="fs-4 fw-bold texto-ouro mt-1">
                R$ {{ number_format($relatorio['total_arrecadado'], 2, ',', '.') }}
            </div>
            <div class="small text-secondary">{{ $relatorio['quantidade_pagos'] }} pagamento(s) confirmado(s)</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-taverna p-3 h-100">
            <div class="small text-secondary text-uppercase">Total Reembolsado</div>
            <div class="fs-4 fw-bold text-light mt-1">
                R$ {{ number_format($relatorio['total_reembolsado'], 2, ',', '.') }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-taverna p-3 h-100">
            <div class="small text-secondary text-uppercase">Total Pendente</div>
            <div class="fs-4 fw-bold text-warning mt-1">
                R$ {{ number_format($relatorio['total_pendente'], 2, ',', '.') }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-taverna p-3 h-100">
            <div class="small text-secondary text-uppercase">Total Recusado</div>
            <div class="fs-4 fw-bold text-danger mt-1">
                R$ {{ number_format($relatorio['total_recusado'], 2, ',', '.') }}
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card card-taverna p-3 h-100">
            <h2 class="h6 texto-ouro text-uppercase mb-3">Pagos por Origem</h2>
            <table class="table table-taverna table-sm mb-0">
                <thead>
                    <tr class="small text-secondary">
                        <th>Origem</th>
                        <th>Qtd.</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($relatorio['por_origem'] as $item)
                        <tr>
                            <td>{{ $item['label'] }}</td>
                            <td>{{ $item['quantidade'] }}</td>
                            <td class="text-end fw-bold texto-ouro">R$ {{ number_format($item['total'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-taverna p-3 h-100">
            <h2 class="h6 texto-ouro text-uppercase mb-3">Pagos por Método</h2>
            <table class="table table-taverna table-sm mb-0">
                <thead>
                    <tr class="small text-secondary">
                        <th>Método</th>
                        <th>Qtd.</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($relatorio['por_metodo'] as $item)
                        <tr>
                            <td>{{ $item['label'] }}</td>
                            <td>{{ $item['quantidade'] }}</td>
                            <td class="text-end fw-bold texto-ouro">R$ {{ number_format($item['total'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card card-taverna p-3 mb-5">
    <h2 class="h6 texto-ouro text-uppercase mb-3">Movimentações no Período ({{ $relatorio['quantidade_total'] }})</h2>
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th>Data</th>
                    <th>Cliente</th>
                    <th>Origem</th>
                    <th>Método</th>
                    <th>Valor</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($relatorio['pagamentos'] as $pagamento)
                    <tr>
                        <td class="small text-secondary">{{ $pagamento->data_pagamento?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td>{{ $pagamento->usuario->nome ?? 'Usuário removido' }}</td>
                        <td class="small">{{ $pagamento->origem->label() }}</td>
                        <td class="small">{{ $pagamento->metodo_pagamento->label() }}</td>
                        <td class="fw-bold texto-ouro">R$ {{ number_format((float) $pagamento->valor, 2, ',', '.') }}</td>
                        <td><span class="badge {{ $pagamento->status->badgeClass() }} text-uppercase">{{ $pagamento->status->label() }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Nenhum pagamento registrado neste período.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
