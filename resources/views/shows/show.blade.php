@extends('main')
@section('titulo', $show->titulo . ' — Guris Comedy Club')
@section('conteudo')

@php
    $comediantesAtuais = $show->apresentacoes->pluck('comediante_id')->all();
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">{{ $show->titulo }}</h1>
        <p class="small text-secondary mb-0">
            {{ $show->tipo }} • {{ $show->data_hora->format('d/m/Y \à\s H:i') }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('shows.edit', $show) }}" class="btn btn-outline-warning btn-sm">Editar Show Completo</a>
        <a href="{{ route('shows.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Shows</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card card-taverna p-4 h-100">
            <h2 class="h5 titulo-serif texto-ouro mb-3">Informações do Espetáculo</h2>
            <dl class="row mb-0 small">
                <dt class="col-sm-5 text-secondary">Status</dt>
                <dd class="col-sm-7">
                    <span class="badge {{ $show->status->badgeClass() }}">{{ $show->status->label() }}</span>
                </dd>

                <dt class="col-sm-5 text-secondary">Data e Hora</dt>
                <dd class="col-sm-7">{{ $show->data_hora->format('d/m/Y H:i') }}</dd>

                <dt class="col-sm-5 text-secondary">Tipo</dt>
                <dd class="col-sm-7">{{ $show->tipo }}</dd>

                <dt class="col-sm-5 text-secondary">Preço Base</dt>
                <dd class="col-sm-7 fw-bold texto-ouro">R$ {{ number_format((float) $show->preco_base, 2, ',', '.') }}</dd>

                <dt class="col-sm-5 text-secondary">Capacidade / Reservas</dt>
                <dd class="col-sm-7">{{ $show->ingressosReservas->count() }} / {{ $show->limite_pessoas }} lugares</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-taverna p-4 h-100">
            <h2 class="h5 titulo-serif texto-ouro mb-2">Editar Comediante e Data</h2>
            <p class="small text-secondary mb-3">
                Ajuste rápido da data/hora do show e dos comediantes escalados (<code>editarComedianteEData</code>).
            </p>

            <form action="{{ route('shows.editarComedianteData', $show) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="quick_data_hora" class="form-label text-secondary small">Nova Data e Hora *</label>
                    <input type="datetime-local" id="quick_data_hora" name="data_hora" required
                           class="form-control @error('data_hora') is-invalid @enderror"
                           value="{{ old('data_hora', $show->data_hora->format('Y-m-d\TH:i')) }}">
                    @error('data_hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small">Comediantes Escalados</label>
                    <div class="row g-2 p-2 rounded border" style="border-color: var(--borda) !important; background-color: var(--bg);">
                        @forelse($comediantes as $comediante)
                            <div class="col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="comediantes[]"
                                           value="{{ $comediante->id }}"
                                           id="quick_comediante_{{ $comediante->id }}"
                                           @checked(in_array($comediante->id, old('comediantes', $comediantesAtuais)))>
                                    <label class="form-check-label small" for="quick_comediante_{{ $comediante->id }}">
                                        {{ $comediante->nome }}
                                    </label>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 small text-secondary">Nenhum comediante cadastrado.</div>
                        @endforelse
                    </div>
                </div>

                <button type="submit" class="btn btn-ouro btn-sm px-4">Salvar Comediantes e Data</button>
            </form>
        </div>
    </div>
</div>

<div class="card card-taverna p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 titulo-serif texto-ouro mb-0">Apresentações (Line-up)</h2>
        <a href="{{ route('apresentacoes.create') }}" class="btn btn-outline-warning btn-sm">+ Nova Apresentação</a>
    </div>
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th>Comediante</th>
                    <th>Título da Apresentação</th>
                    <th>Duração</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($show->apresentacoes as $apresentacao)
                    <tr>
                        <td class="fw-bold">{{ $apresentacao->comediante->nome ?? 'Removido' }}</td>
                        <td>{{ $apresentacao->titulo }}</td>
                        <td class="small text-secondary">{{ $apresentacao->duracao_minutos }} min</td>
                        <td class="text-end">
                            <a href="{{ route('apresentacoes.edit', $apresentacao->id) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-3">Nenhuma apresentação vinculada a este show.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card card-taverna p-4 mb-5">
    <h2 class="h5 titulo-serif texto-ouro mb-3">Ingressos e Reservas ({{ $show->ingressosReservas->count() }})</h2>
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Tipo</th>
                    <th>Espaço</th>
                    <th>Valor</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($show->ingressosReservas as $ingresso)
                    <tr>
                        <td>#{{ $ingresso->id }}</td>
                        <td>{{ $ingresso->usuario->nome ?? 'Usuário removido' }}</td>
                        <td class="small text-uppercase">{{ $ingresso->tipo_ingresso->value ?? $ingresso->tipo_ingresso }}</td>
                        <td class="small text-secondary">
                            {{ $ingresso->espaco ? ($ingresso->espaco->tipo->value . ' #' . $ingresso->espaco->numero) : 'Sem espaço reservado' }}
                        </td>
                        <td class="texto-ouro fw-bold">R$ {{ number_format((float) $ingresso->valor, 2, ',', '.') }}</td>
                        <td class="small text-uppercase">{{ $ingresso->status->value ?? $ingresso->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-3">Nenhum ingresso ou reserva registrado para este show.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
