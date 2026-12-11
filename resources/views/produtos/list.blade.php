@extends('main')
@section('titulo', 'Cardápio do Bar')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Cardápio do Bar</h1>
        <p class="small text-secondary mb-0">Comidas e bebidas servidas durante os shows.</p>
    </div>
    <a href="{{ route('produtos.create') }}" class="btn btn-ouro">+ Novo Produto</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- BUSCA: envia para ProdutoController@search --}}
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('produtos.search') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-6">
            <input type="text" name="busca" value="{{ request('busca') }}" class="form-control" placeholder="Pesquisar pelo nome do produto...">
        </div>
        <div class="col-12 col-md-3">
            <select name="categoria" class="form-select">
                <option value="">Categoria: todas</option>
                @foreach (['Bebida', 'Comida', 'Sobremesa'] as $categoria)
                    <option value="{{ $categoria }}" @selected(request('categoria') === $categoria)>{{ $categoria }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Buscar</button>
            @if (request('busca') || request('categoria'))
                <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
            @endif
        </div>
    </form>
</div>

{{-- LISTA: um card por produto --}}
<div class="row g-4 mb-5">
    @forelse ($dados as $produto)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-taverna h-100 overflow-hidden">

                {{-- Imagem do upload (ou um ícone, se o produto não tiver imagem) --}}
                @if ($produto->imagem)
                    <img src="{{ asset('storage/' . $produto->imagem) }}" alt="Foto de {{ $produto->nome }}"
                         class="card-img-top" style="height: 180px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center texto-ouro" style="height: 180px; background-color: #26211d;">
                        <i class="bi bi-cup-straw fs-1"></i>
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <h2 class="h5 titulo-serif texto-ouro mb-0">{{ $produto->nome }}</h2>
                        <span class="badge bg-dark border border-secondary">{{ $produto->categoria }}</span>
                    </div>

                    <p class="fs-4 fw-bold mb-2">R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>

                    <p class="small text-secondary flex-grow-1">{{ $produto->descricao }}</p>

                    <div class="d-flex gap-2">
                        <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-outline-warning btn-sm flex-fill">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST" class="flex-fill"
                              onsubmit="return confirm('Deseja realmente excluir este produto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-trash"></i> Deletar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-taverna p-4 text-center text-secondary">Nenhum produto encontrado.</div>
        </div>
    @endforelse
</div>
@stop
