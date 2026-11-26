@extends('main')
@section('titulo', 'Ingresso #' . $ingresso->id . ' — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Ingresso #{{ $ingresso->id }}</h1>
        <p class="small text-secondary mb-0">
            {{ $ingresso->usuario->nome ?? 'Usuário removido' }} •
            {{ $ingresso->show->titulo ?? 'Show removido' }} •
            {{ $ingresso->data_reserva->format('d/m/Y H:i') }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('ingressos.edit', $ingresso) }}" class="btn btn-outline-warning btn-sm">Editar</a>
        <a href="{{ route('ingressos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Ingressos</a>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Informações do Ingresso --}}
    <div class="col-lg-6">
        <div class="card card-taverna p-4 h-100">
            <h2 class="h5 titulo-serif texto-ouro mb-3">Informações do Ingresso</h2>
            <dl class="row mb-0 small">
                <dt class="col-sm-5 text-secondary">Status</dt>
                <dd class="col-sm-7">
                    <span class="badge {{ $ingresso->status->badgeClass() }}">{{ $ingresso->status->label() }}</span>
                </dd>

                <dt class="col-sm-5 text-secondary">Tipo</dt>
                <dd class="col-sm-7">
                    <span class="badge {{ $ingresso->tipo_ingresso->badgeClass() }}">{{ $ingresso->tipo_ingresso->label() }}</span>
                </dd>

                <dt class="col-sm-5 text-secondary">Valor</dt>
                <dd class="col-sm-7 fw-bold texto-ouro">R$ {{ number_format((float) $ingresso->valor, 2, ',', '.') }}</dd>

                <dt class="col-sm-5 text-secondary">Data da Reserva</dt>
                <dd class="col-sm-7">{{ $ingresso->data_reserva->format('d/m/Y H:i') }}</dd>

                <dt class="col-sm-5 text-secondary">Expira Em</dt>
                <dd class="col-sm-7">{{ $ingresso->expira_em ? $ingresso->expira_em->format('d/m/Y H:i') : '—' }}</dd>

                <dt class="col-sm-5 text-secondary">QR Code</dt>
                <dd class="col-sm-7">
                    @if($ingresso->qr_code)
                        <code class="text-break">{{ $ingresso->qr_code }}</code>
                    @else
                        <span class="text-secondary">Não gerado</span>
                    @endif
                </dd>

                <dt class="col-sm-5 text-secondary">Cliente</dt>
                <dd class="col-sm-7">
                    {{ $ingresso->usuario->nome ?? 'Removido' }}
                    <div class="text-secondary">{{ $ingresso->usuario->email ?? '' }}</div>
                    @if($ingresso->usuario?->plano)
                        <span class="badge bg-info text-dark">Plano: {{ $ingresso->usuario->plano->nome }}</span>
                    @endif
                </dd>

                <dt class="col-sm-5 text-secondary">Show</dt>
                <dd class="col-sm-7">{{ $ingresso->show->titulo ?? 'Removido' }}</dd>

                <dt class="col-sm-5 text-secondary">Espaço</dt>
                <dd class="col-sm-7">
                    {{ $ingresso->espaco ? ($ingresso->espaco->tipo->value . ' #' . $ingresso->espaco->numero) : 'Sem espaço reservado' }}
                </dd>
            </dl>
        </div>
    </div>

    {{-- Ações do Diagrama --}}
    <div class="col-lg-6">
        <div class="card card-taverna p-4 h-100">
            <h2 class="h5 titulo-serif texto-ouro mb-3">Ações</h2>

            {{-- Gerar QR Code --}}
            <div class="mb-4">
                <h3 class="h6 text-secondary">Gerar / Confirmar QR Code</h3>
                <p class="small text-secondary mb-2">Gera o QR code e confirma o ingresso (<code>gerarIngresso</code>).</p>
                <form action="{{ route('ingressos.gerarQr', $ingresso) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-ouro btn-sm">Gerar QR Code</button>
                </form>
            </div>

            <hr class="border-secondary">

            {{-- Reservar Mesa --}}
            <div class="mb-4">
                <h3 class="h6 text-secondary">Reservar / Trocar Mesa (<code>reservarMesa</code>)</h3>
                <form action="{{ route('ingressos.reservarMesa', $ingresso) }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    @method('PATCH')
                    <div class="col-md-8">
                        <label for="mesa_espaco_id" class="form-label text-secondary small">Espaço</label>
                        <select id="mesa_espaco_id" name="espaco_id" class="form-select">
                            <option value="">Remover espaço</option>
                            @foreach($espacos as $espaco)
                                <option value="{{ $espaco->id }}"
                                        @selected($ingresso->espaco_id == $espaco->id)>
                                    {{ $espaco->tipo->value }} #{{ $espaco->numero }} (cap. {{ $espaco->capacidade }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-outline-warning btn-sm w-100">Atualizar Espaço</button>
                    </div>
                </form>
            </div>

            <hr class="border-secondary">

            {{-- Cancelar / Trocar --}}
            <div>
                <h3 class="h6 text-secondary">Cancelar ou Trocar Show (<code>cancelarTrocar</code>)</h3>
                <p class="small text-secondary mb-2">Deixe os campos vazios para cancelar o ingresso; preencha para trocar show/espaço.</p>
                <form action="{{ route('ingressos.cancelarTrocar', $ingresso) }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    @method('PATCH')
                    <div class="col-md-5">
                        <label for="novo_show_id" class="form-label text-secondary small">Novo Show</label>
                        <select id="novo_show_id" name="novo_show_id" class="form-select">
                            <option value="">Nenhum (cancelar)</option>
                            @foreach($shows as $show)
                                <option value="{{ $show->id }}">{{ $show->titulo }} — {{ $show->data_hora->format('d/m/Y') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="novo_espaco_id" class="form-label text-secondary small">Novo Espaço</label>
                        <select id="novo_espaco_id" name="novo_espaco_id" class="form-select">
                            <option value="">Nenhum</option>
                            @foreach($espacos as $espaco)
                                <option value="{{ $espaco->id }}">{{ $espaco->tipo->value }} #{{ $espaco->numero }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100"
                                onclick="return confirm('Deseja cancelar ou trocar este ingresso?')">Cancelar / Trocar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Pagamentos vinculados --}}
<div class="card card-taverna p-4 mb-5">
    <h2 class="h5 titulo-serif texto-ouro mb-3">Pagamentos Vinculados ({{ $ingresso->pagamentos->count() }})</h2>
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th>#</th>
                    <th>Data</th>
                    <th>Origem</th>
                    <th>Método</th>
                    <th>Valor</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ingresso->pagamentos as $pagamento)
                    <tr>
                        <td><a href="{{ route('pagamentos.show', $pagamento) }}" class="text-info">#{{ $pagamento->id }}</a></td>
                        <td class="small text-secondary">{{ $pagamento->data_pagamento?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td class="small">{{ $pagamento->origem->label() }}</td>
                        <td class="small">{{ $pagamento->metodo_pagamento->label() }}</td>
                        <td class="fw-bold texto-ouro">R$ {{ number_format((float) $pagamento->valor, 2, ',', '.') }}</td>
                        <td><span class="badge {{ $pagamento->status->badgeClass() }} text-uppercase">{{ $pagamento->status->label() }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-3">Nenhum pagamento vinculado a este ingresso.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
