@extends('main')
@section('titulo', 'Pagamento #' . $pagamento->id . ' — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Detalhes do Pagamento #{{ $pagamento->id }}</h1>
        <p class="small text-secondary mb-0">
            {{ $pagamento->origem->label() }} • {{ $pagamento->metodo_pagamento->label() }}
        </p>
    </div>
    <div class="d-flex gap-2">
        @if($pagamento->status === \App\Enums\StatusPagamento::PAGO)
            <form action="{{ route('pagamentos.reembolso', $pagamento) }}" method="POST"
                  onsubmit="return confirm('Deseja processar o reembolso deste pagamento?')">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Processar Reembolso</button>
            </form>
        @endif
        <a href="{{ route('pagamentos.edit', $pagamento) }}" class="btn btn-outline-warning btn-sm">Editar</a>
        <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Pagamentos</a>
    </div>
</div>

<div class="card card-taverna p-4 mb-5" style="max-width: 820px;">
    <dl class="row mb-0">
        <dt class="col-sm-4 text-secondary">Cliente / Usuário</dt>
        <dd class="col-sm-8">
            {{ $pagamento->usuario->nome ?? 'Usuário removido' }}
            @if($pagamento->usuario)
                <span class="small text-secondary">({{ $pagamento->usuario->email }})</span>
            @endif
        </dd>

        <dt class="col-sm-4 text-secondary">Origem</dt>
        <dd class="col-sm-8">{{ $pagamento->origem->label() }}</dd>

        <dt class="col-sm-4 text-secondary">Vínculo</dt>
        <dd class="col-sm-8">
            @if($pagamento->plano)
                Plano {{ $pagamento->plano->nome }}
            @elseif($pagamento->ingressoReserva)
                Reserva #{{ $pagamento->ingressoReserva->id }}
                @if($pagamento->ingressoReserva->show)
                    — {{ $pagamento->ingressoReserva->show->titulo }}
                @endif
                ({{ $pagamento->ingressoReserva->status->value ?? $pagamento->ingressoReserva->status }})
            @else
                <span class="text-secondary">Nenhum vínculo específico</span>
            @endif
        </dd>

        <dt class="col-sm-4 text-secondary">Método de Pagamento</dt>
        <dd class="col-sm-8">{{ $pagamento->metodo_pagamento->label() }}</dd>

        <dt class="col-sm-4 text-secondary">Valor</dt>
        <dd class="col-sm-8 fw-bold texto-ouro">R$ {{ number_format((float) $pagamento->valor, 2, ',', '.') }}</dd>

        <dt class="col-sm-4 text-secondary">Data do Pagamento</dt>
        <dd class="col-sm-8">{{ $pagamento->data_pagamento ? $pagamento->data_pagamento->format('d/m/Y H:i') : '—' }}</dd>

        <dt class="col-sm-4 text-secondary">Status</dt>
        <dd class="col-sm-8">
            <span class="badge {{ $pagamento->status->badgeClass() }} text-uppercase">{{ $pagamento->status->label() }}</span>
        </dd>

        <dt class="col-sm-4 text-secondary">Nota Fiscal</dt>
        <dd class="col-sm-8">
            @if($pagamento->numero_nf)
                {{ $pagamento->numero_nf }}
                @if($pagamento->link_nf)
                    — <a href="{{ $pagamento->link_nf }}" target="_blank" rel="noopener noreferrer" class="texto-ouro">Abrir PDF</a>
                @endif
            @else
                <span class="text-secondary">Não emitida</span>
            @endif
        </dd>
    </dl>
</div>
@stop
