@extends('main')
@section('titulo', 'Listagem de Usuarios')
@section('conteudo')
    <div class="row">

        <h3>Listagem de Usuarios</h3>
        <form action="{{ route('usuario.search') }}" method="post">
            @csrf
            <div class="row">
                <div class="col-2">
                    <label for="nome">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="nome">Nome</option>
                        <option value="data_nascimento"> Data de nascimento</option>
                        <option value="numero_identificacao">Numero de Identificação</option>
                        <option value="endereco">Endereço</option>
                        <option value="telefone">Telefone</option>
                        <option value="email">Email</option>
                        <option value="tipo_perfil">Tipo Perfil</option>
                        <option value="status_mensalidade">Status Mensalidade</option>
                        <option value="biometria">Biometria</option>

                        
                        
                    </select>
                </div>
                <div class="col-5">
                    <label for="valor">Valor</label>
                    <input type="text" name="valor" placeholder="Pesquisar..." class="form-control">
                </div>
                <div class="col-5">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                    <a href="{{ url('usuario/create') }}" class="btn btn-success"> Novo</a>
                </div>
            </div>
        </form>

    </div>


    <div class="row mt-4">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Data de nascimento</th>
                    <th scope="col">Numero identificacao</th>
                    <th scope="col">Endereço</th>
                    <th scope="col">Telefone</th>
                    <th scope="col">Tipo Perfil</th>
                    <th scope="col">Status Mensalidade</th>
                    <th scope="col">Email</th>
                    <th scope="col">Biometria</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dados as $item)
                    <tr>
                        <th scope='row'>{{ $item->id }}</th>
                        <td>{{ $item->nome }}</td>
                        <td>{{ $item->data_nascimento }}</td>
                        <td>{{ $item->numero_identificacao }}</td>
                        <td>{{ $item->endereco }}</td>
                        <td>{{ $item->telefone }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->password }}</td>
                        <td>{{ $item->tipo_perfil }}</td>
                        <td>{{ $item->status_mensalidade }}</td>
                        <td>{{ $item->biometria }}</td>
                        <td>
                            <a class='btn btn-warning' title='Editar' href="{{ route('usuario.edit', $item->id) }}">Editar</a>
                        </td>
                        <td>
                            <form action="{{ route('usuario.destroy', $item->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class='btn btn-danger' title='Excluir'
                                    onclick="return confirm('Deseja realmente excluir?')">Deletar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@stop