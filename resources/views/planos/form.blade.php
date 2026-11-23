@extends('main')
@section('titulo', $data->exists ? 'Editar Plano' : 'Novo Plano')
@section('conteudo')

@php
    // O mesmo formulário serve para cadastrar e editar:
    // se o plano já existe no banco, envia para "update"; se não, para "store"
    $action = $data->exists ? route('planos.update', $data->id) : route('planos.store');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">{{ $data->exists ? 'Editar Plano' : 'Cadastrar Novo Plano' }}</h1>
        <p class="small text-secondary mb-0">Campos com * são obrigatórios.</p>
    </div>
    <a href="{{ route('planos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Planos</a>
</div>

<div class="card card-taverna p-4 mb-5" style="max-width: 900px;">
    {{-- enctype="multipart/form-data" é obrigatório para enviar arquivos (upload) --}}
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($data->exists)
            @method('PUT')
        @endif

        <div class="row g-3 mb-3">
            <div class="col-12 col-md-8">
                <label for="nome" class="form-label text-secondary">Nome do plano *</label>
                <input type="text" name="nome" id="nome" maxlength="50" required
                       class="form-control @error('nome') is-invalid @enderror"
                       value="{{ old('nome', $data->nome) }}" placeholder="Ex.: VIP, VIP_PLUS">
                @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="valor_mensal" class="form-label text-secondary">Valor mensal (R$) *</label>
                <input type="number" name="valor_mensal" id="valor_mensal" step="0.01" min="0" required
                       class="form-control @error('valor_mensal') is-invalid @enderror"
                       value="{{ old('valor_mensal', $data->valor_mensal) }}" placeholder="49.90">
                @error('valor_mensal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label text-secondary">Benefícios * <span class="small">(um por linha)</span></label>
            <textarea name="descricao" id="descricao" rows="5" maxlength="1000" required
                      class="form-control @error('descricao') is-invalid @enderror"
                      placeholder="Entrada prioritária&#10;10% de desconto no bar">{{ old('descricao', $data->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check form-switch mb-3">
            {{-- O hidden manda "0" quando o checkbox está desmarcado (checkbox desmarcado não é enviado) --}}
            <input type="hidden" name="permite_camarote" value="0">
            <input type="checkbox" name="permite_camarote" id="permite_camarote" value="1" class="form-check-input"
                   @checked(old('permite_camarote', $data->permite_camarote))>
            <label for="permite_camarote" class="form-check-label">Permite acesso ao camarote</label>
        </div>

        <div class="mb-3">
            <label for="imagem" class="form-label text-secondary">Imagem do plano</label>
            <input type="file" name="imagem" id="imagem" accept="image/png, image/jpeg, image/webp"
                   class="form-control @error('imagem') is-invalid @enderror">
            @error('imagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">JPG, PNG ou WEBP de até 2 MB.@if($data->imagem) Enviar uma nova imagem substitui a atual.@endif</div>
        </div>

        {{-- Na edição, mostra a imagem que já está salva --}}
        @if($data->imagem)
            <div class="mb-3">
                <p class="small text-secondary mb-1">Imagem atual:</p>
                <img src="{{ asset('storage/' . $data->imagem) }}" alt="Imagem atual do plano"
                     class="rounded border" style="max-height: 160px; max-width: 100%;">
            </div>
        @endif

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-ouro px-4">Salvar</button>
            <a href="{{ route('planos.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
        </div>
    </form>
</div>
@stop
