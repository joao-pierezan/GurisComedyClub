@extends('main')
@section('titulo', 'Formulário de Comentários')
@section('conteudo')

@php
    if (!empty($data->id)) {
        $action = route('comentarios.update', $data->id);
    } else {
        $action = route('comentarios.store');
    }
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Formulário Comentário</h1>
        <p class="small text-secondary mb-0">Campos com * são obrigatórios.</p>
    </div>
    <a href="{{ route('comentarios.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Comentários</a>
</div>

<div class="card card-taverna p-4 mb-5" style="max-width: 900px;">
    <form action="{{ $action }}" method="post">
        @csrf
        @if (!empty($data->id))
            @method('PUT')
        @endif

        <input type="hidden" name="id" value="{{ old('id', $data->id ?? '') }}">

        <div class="row g-3 mb-3">
            <div class="col-12 col-md-6">
                <label for="usuario_id" class="form-label text-secondary">Usuário *</label>
                <select name="usuario_id" id="usuario_id" class="form-select" required>
                    <option value="">Selecione um usuário...</option>
                    @foreach ($usuario as $item)
                        @php
                           $isSelected = (old('usuario_id', $data->usuario->first()->id ?? '') == $item->id);
                        @endphp
                        <option value="{{ $item->id }}" {{ $isSelected ? 'selected' : '' }}>
                            {{ $item->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6">
                <label for="nota" class="form-label text-secondary">Nota de 0 a 10 *</label>
                <input type="number" step="0.01" min="0" max="10" name="nota" id="nota" class="form-control" value="{{ old('nota', $data->nota ?? '') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="texto" class="form-label text-secondary">Comentário *</label>
            <textarea name="texto" id="texto" class="form-control" rows="4" required>{{ old('texto', $data->texto ?? '') }}</textarea>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-ouro px-4">Salvar</button>
            <a href="{{ route('comentarios.index') }}" class="btn btn-outline-secondary text-light">Voltar</a>
        </div>
    </form>
</div>
@stop
