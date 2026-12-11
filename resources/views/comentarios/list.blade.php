@extends('main')
@section('titulo', 'Lista de Comentários')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Comentários</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('comentarios.relatorio') }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> Gerar PDF
        </a>
        <a href="{{ route('comentarios.create') }}" class="btn btn-ouro">
            <i class="bi bi-chat-left-text"></i> Escrever comentário
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('comentarios.search') }}" method="get" class="row g-2 align-items-center">
        <div class="col-md-9">
            <input type="text" name="busca" id="busca" class="form-control" placeholder="Pesquisar..." value="{{ request('busca') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Buscar</button>
            @if (request('busca'))
                <a href="{{ route('comentarios.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
            @endif
        </div>
    </form>
</div>

<div class="d-flex flex-column gap-3 mb-5">
    @forelse ($dados as $item)
        @php
            $autor = $item->usuario->pluck('nome')->implode(', '); // precisa do pluck pq vem numa lista, ai o pluck tira só os nomes
            $inicial = mb_strtoupper(mb_substr($autor, 0, 1));
        @endphp

        <div class="card card-taverna p-3">
            <div class="d-flex gap-3">
                <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center fw-bold texto-ouro"
                     style="width: 48px; height: 48px; background-color: #26211d; border: 1px solid var(--borda);">
                    {{ $inicial }}
                </div>

                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <span class="fw-bold text-light">{{ $autor }}</span>
                        <span class="badge bg-dark border border-secondary texto-ouro">{{ $item->nota }}/10</span>
                    </div>
                    <p class="text-light mt-2 mb-2" style="white-space: pre-line;">{{ $item->texto }}</p>
                    <div class="d-flex gap-3 small">
                        <a href="{{ route('comentarios.edit', $item->id) }}" class="text-secondary text-decoration-none">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <form action="{{ route('comentarios.destroy', $item->id) }}" method="post" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none" style="font-size: inherit;">
                                <i class="bi bi-trash"></i> Excluir
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card card-taverna p-5 text-center text-secondary">
            <i class="bi bi-chat-square-dots fs-1 d-block mb-2"></i>
            Nenhum comentário ainda
        </div>
    @endforelse
</div>
@stop