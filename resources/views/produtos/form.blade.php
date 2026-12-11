@extends('main')
@section('titulo', $data->exists ? 'Editar Produto' : 'Novo Produto')
@section('conteudo')

@php
    // O mesmo formulário serve para cadastrar e editar:
    // se o produto já existe no banco, envia para "update"; se não, para "store"
    $action = $data->exists ? route('produtos.update', $data->id) : route('produtos.store');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">{{ $data->exists ? 'Editar Produto' : 'Cadastrar Novo Produto' }}</h1>
        <p class="small text-secondary mb-0">Campos com * são obrigatórios.</p>
    </div>
    <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para o Cardápio</a>
</div>

<div class="card card-taverna p-4 mb-5" style="max-width: 900px;">
    {{-- enctype="multipart/form-data" é obrigatório para enviar arquivos (upload) --}}
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($data->exists)
            @method('PUT')
        @endif

        <div class="row g-3 mb-3">
            <div class="col-12 col-md-6">
                <label for="nome" class="form-label text-secondary">Nome do produto *</label>
                <input type="text" name="nome" id="nome" maxlength="80" required
                       class="form-control @error('nome') is-invalid @enderror"
                       value="{{ old('nome', $data->nome) }}" placeholder="Ex.: Batata frita">
                @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-3">
                <label for="categoria" class="form-label text-secondary">Categoria *</label>
                <select name="categoria" id="categoria" required class="form-select @error('categoria') is-invalid @enderror">
                    <option value="">Selecione...</option>
                    @foreach (['Bebida', 'Comida', 'Sobremesa'] as $categoria)
                        <option value="{{ $categoria }}" @selected(old('categoria', $data->categoria) === $categoria)>{{ $categoria }}</option>
                    @endforeach
                </select>
                @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-3">
                <label for="preco" class="form-label text-secondary">Preço (R$) *</label>
                <input type="number" name="preco" id="preco" step="0.01" min="0" required
                       class="form-control @error('preco') is-invalid @enderror"
                       value="{{ old('preco', $data->preco) }}" placeholder="19.90">
                @error('preco') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label text-secondary">Descrição *</label>
            <textarea name="descricao" id="descricao" rows="3" maxlength="500" required
                      class="form-control @error('descricao') is-invalid @enderror"
                      placeholder="Ex.: Porção de 400g com cheddar e bacon">{{ old('descricao', $data->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="imagem" class="form-label text-secondary">Foto do produto</label>
            <input type="file" name="imagem" id="imagem" accept="image/png, image/jpeg, image/webp"
                   class="form-control @error('imagem') is-invalid @enderror">
            @error('imagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">JPG, PNG ou WEBP de até 2 MB.@if ($data->imagem) Enviar uma nova foto substitui a atual.@endif</div>
        </div>

        {{-- Na edição, mostra a imagem que já está salva --}}
        @if ($data->imagem)
            <div class="mb-3">
                <p class="small text-secondary mb-1">Foto atual:</p>
                <img src="{{ asset('storage/' . $data->imagem) }}" alt="Foto atual do produto"
                     class="rounded border" style="max-height: 160px; max-width: 100%;">
            </div>
        @endif

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-ouro px-4">Salvar</button>
            <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
        </div>
    </form>
</div>
@stop
