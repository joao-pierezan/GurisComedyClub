@extends('main')
@section('titulo', $data->exists ? 'Editar Apresentação' : 'Nova Apresentação')
@section('conteudo')

@php
    // O mesmo formulário serve para cadastrar e editar
    $action = $data->exists ? route('apresentacoes.update', $data->id) : route('apresentacoes.store');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">{{ $data->exists ? 'Editar Apresentação' : 'Cadastrar Nova Apresentação' }}</h1>
        <p class="small text-secondary mb-0">Campos com * são obrigatórios.</p>
    </div>
    <a href="{{ route('apresentacoes.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para o Catálogo</a>
</div>

<div class="card card-taverna p-4 mb-5" style="max-width: 900px;">
    {{-- enctype="multipart/form-data" é obrigatório para enviar arquivos (upload) --}}
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($data->exists)
            @method('PUT')
        @endif

        <div class="row g-3 mb-3">
            {{-- Select do relacionamento com Show --}}
            <div class="col-12 col-md-6">
                <label for="show_id" class="form-label text-secondary">Show *</label>
                <select name="show_id" id="show_id" required class="form-select @error('show_id') is-invalid @enderror">
                    <option value="">Selecione o show...</option>
                    @foreach($shows as $show)
                        <option value="{{ $show->id }}" @selected(old('show_id', $data->show_id) == $show->id)>
                            {{ $show->titulo }} ({{ $show->data_hora->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
                @error('show_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Select do relacionamento com Usuário (só comediantes) --}}
            <div class="col-12 col-md-6">
                <label for="comediante_id" class="form-label text-secondary">Comediante *</label>
                <select name="comediante_id" id="comediante_id" required class="form-select @error('comediante_id') is-invalid @enderror">
                    <option value="">Selecione o comediante...</option>
                    @foreach($comediantes as $comediante)
                        <option value="{{ $comediante->id }}" @selected(old('comediante_id', $data->comediante_id) == $comediante->id)>
                            {{ $comediante->nome }}
                        </option>
                    @endforeach
                </select>
                @error('comediante_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-12 col-md-9">
                <label for="titulo" class="form-label text-secondary">Título da apresentação *</label>
                <input type="text" name="titulo" id="titulo" maxlength="150" required
                       class="form-control @error('titulo') is-invalid @enderror"
                       value="{{ old('titulo', $data->titulo) }}" placeholder="Ex.: Crônicas do Ônibus">
                @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-3">
                <label for="duracao_minutos" class="form-label text-secondary">Duração (min) *</label>
                <input type="number" name="duracao_minutos" id="duracao_minutos" min="1" max="240" required
                       class="form-control @error('duracao_minutos') is-invalid @enderror"
                       value="{{ old('duracao_minutos', $data->duracao_minutos) }}" placeholder="15">
                @error('duracao_minutos') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label text-secondary">Descrição *</label>
            <textarea name="descricao" id="descricao" rows="4" maxlength="1000" required
                      class="form-control @error('descricao') is-invalid @enderror"
                      placeholder="Sobre o que é o número?">{{ old('descricao', $data->descricao) }}</textarea>
            @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="imagem" class="form-label text-secondary">Foto da apresentação</label>
            <input type="file" name="imagem" id="imagem" accept="image/png, image/jpeg, image/webp"
                   class="form-control @error('imagem') is-invalid @enderror">
            @error('imagem') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">JPG, PNG ou WEBP de até 2 MB.@if($data->imagem) Enviar uma nova foto substitui a atual.@endif</div>
        </div>

        {{-- Na edição, mostra a imagem que já está salva --}}
        @if($data->imagem)
            <div class="mb-3">
                <p class="small text-secondary mb-1">Foto atual:</p>
                <img src="{{ asset('storage/' . $data->imagem) }}" alt="Foto atual da apresentação"
                     class="rounded border" style="max-height: 160px; max-width: 100%;">
            </div>
        @endif

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-ouro px-4">Salvar</button>
            <a href="{{ route('apresentacoes.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
        </div>
    </form>
</div>
@stop
