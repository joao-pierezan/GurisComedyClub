@extends('main')
@section('titulo', 'Lista de Comentários')
@section('conteudo')
    <div class="row">
        <h4>Comentários</h4>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('comentarios.search') }}" method="get">
            <div class="col-6 mb-3">
                <label for="busca">Pesquisar</label>
                <input type="text" name="busca" id="busca" class="form-control" placeholder="Usuário, texto ou nota..." value="{{ request('busca') }}">
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-success">Buscar</button>
                <a href="{{ route('comentarios.create') }}" class="btn btn-primary">Novo</a>
            </div>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuário</th>
                    <th>Nota</th>
                    <th>Comentário</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dados as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                       <td>{{ $item->usuario->pluck('nome')->implode(', ') }}</td>
                        <td>{{ $item->nota }}</td>
                        <td>{{ $item->texto }}</td>
                        <td>
                            <a href="{{ route('comentarios.edit', $item->id) }}" class="btn btn-sm btn-primary">Editar</a>

                            <form action="{{ route('comentarios.destroy', $item->id) }}" method="post" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@stop