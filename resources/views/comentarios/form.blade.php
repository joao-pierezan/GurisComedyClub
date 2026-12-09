@extends('main')
@section('titulo', 'Formulário de Comentários')
@section('conteudo')
    <div class="row">
        @php
            if (!empty($data->id)) {
                $action = route('comentarios.update', $data->id);
            } else {
                $action = route('comentarios.store');
            }
        @endphp

        <h4>Formulário Comentário</h4>
        <form action="{{ $action }}" method="post">
            @csrf
            @if (!empty($data->id))
                @method('PUT')
            @endif

            <input type="hidden" name="id" value="{{ old('id', $data->id ?? '') }}">

            <div class="col-6 mb-3">
                <label for="usuario_id">Usuário</label>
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

            <div class="col-6 mb-3">
                <label for="nota">Nota de 0 a 10</label>
                <input type="number" step="0.01" min="0" max="10" name="nota" id="nota" class="form-control" value="{{ old('nota', $data->nota ?? '') }}" required>
            </div>

            <div class="col-12 mb-3">
                <label for="texto">Comentário</label>
                <textarea name="texto" id="texto" class="form-control" rows="4" required>{{ old('texto', $data->texto ?? '') }}</textarea>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="{{ route('comentarios.index') }}" class="btn btn-primary">Voltar</a>
            </div>
        </form>
    </div>
@stop