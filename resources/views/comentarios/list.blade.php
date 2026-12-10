@extends('main')
@section('titulo', 'Lista de Comentários')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Comentários</h1>
        <p class="small text-secondary mb-0">O que o público está dizendo sobre o clube.</p>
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

<!-- BARRA DE PESQUISA -->
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('comentarios.search') }}" method="get" class="row g-2 align-items-center">
        <div class="col-md-9">
            <input type="text" name="busca" id="busca" class="form-control" placeholder="Pesquisar por usuário, texto ou nota..." value="{{ request('busca') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Buscar</button>
            @if (request('busca'))
                <a href="{{ route('comentarios.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
            @endif
        </div>
    </form>
</div>

<!-- FEED DE COMENTÁRIOS -->
<div class="d-flex flex-column gap-3 mb-5">
    @forelse ($dados as $item)
        @php
            $autor = $item->usuario->pluck('nome')->implode(', ') ?: 'Anônimo';
            $inicial = mb_strtoupper(mb_substr($autor, 0, 1));
            // Nota de 0 a 10 convertida para 0 a 5 estrelas (com meia estrela)
            $estrelas = round((float) $item->nota) / 2;
        @endphp

        <div class="card card-taverna p-3">
            <div class="d-flex gap-3">
                {{-- Avatar com a inicial do autor --}}
                <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center fw-bold texto-ouro"
                     style="width: 48px; height: 48px; background-color: #26211d; border: 1px solid var(--borda);">
                    {{ $inicial }}
                </div>

                <div class="flex-grow-1">
                    {{-- Autor, data e nota --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <div>
                            <span class="fw-bold text-light">{{ $autor }}</span>
                            @if ($item->created_at)
                                <span class="small text-secondary ms-1">· {{ $item->created_at->diffForHumans() }}</span>
                            @endif
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <span class="texto-ouro small" title="Nota {{ $item->nota }} de 10">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($estrelas >= $i)
                                        <i class="bi bi-star-fill"></i>
                                    @elseif ($estrelas >= $i - 0.5)
                                        <i class="bi bi-star-half"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                            </span>
                            <span class="badge bg-dark border border-secondary texto-ouro">{{ $item->nota }}/10</span>
                        </div>
                    </div>

                    {{-- Texto do comentário --}}
                    <p class="text-light mt-2 mb-2" style="white-space: pre-line;">{{ $item->texto }}</p>

                    {{-- Ações --}}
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
            Nenhum comentário ainda. Seja o primeiro a comentar!
        </div>
    @endforelse
</div>
@stop