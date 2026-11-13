@extends('main')
@section('titulo', 'Formulário de Usuarios')
@section('conteudo')
    <div class="row">
        @php
            if (!empty($data->id)) {
                $action = route('usuario.update', $data->id);
            } else {
                $action = route('usuario.store');
            }
        @endphp

        <h4>Formulário Usuarios</h4>
        <form action="{{ $action }}" method="post">
            @csrf
            @if (!empty($data->id))
                @method('PUT')
            @endif

            <input type="hidden" name="id" value="{{ old('id', $data->id ?? '') }}">

            <div class="col-6 mb-3">
                <label for="nome">Nome</label>
                <input type="text" name="nome" class="form-control" value="{{ old('nome', $data->nome ?? '') }}" required>
            </div>

            <div class="col-6 mb-3">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" name="data_nascimento" class="form-control" value="{{ old('data_nascimento', $data->data_nascimento ?? '') }}" required>
            </div>

            <div class="col-6 mb-3">
                <label for="numero_identificacao">Número de Identificação</label>
                <input type="text" name="numero_identificacao" class="form-control" value="{{ old('numero_identificacao', $data->numero_identificacao ?? '') }}">
            </div>

            <div class="col-6 mb-3">
                <label for="endereco">Endereço</label>
                <input type="text" name="endereco" class="form-control" value="{{ old('endereco', $data->endereco ?? '') }}">
            </div>

            <div class="col-6 mb-3">
                <label for="telefone">Telefone</label>
                <input type="text" name="telefone" class="form-control" value="{{ old('telefone', $data->telefone ?? '') }}" required>
            </div>

            <div class="col-6 mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $data->email ?? '') }}" required>
            </div>

            <div class="col-6 mb-3">
                <label for="password">Senha</label>
                <input type="password" name="password" class="form-control" {{ empty($data->id) ? 'required' : '' }} placeholder="{{ !empty($data->id) ? 'Deixe em branco para manter a senha' : '' }}">
            </div>

            <div class="col-6 mb-3">
                <label for="tipo_perfil">Tipo Perfil</label>
                <select name="tipo_perfil" class="form-select" required>
                    <option value="">Selecione...</option>
                    <option value="ESPECTADOR" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'ESPECTADOR') ? 'selected' : '' }}>Espectador</option>
                    <option value="SOCIO" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'SOCIO') ? 'selected' : '' }}>Sócio</option>
                    <option value="COMEDIANTE" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'COMEDIANTE') ? 'selected' : '' }}>Comediante</option>
                    <option value="FUNCIONARIO" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'FUNCIONARIO') ? 'selected' : '' }}>Funcionário</option>
                    <option value="ADMIN" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'ADMIN') ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="col-6 mb-3">
                <label for="status_mensalidade">Status Mensalidade</label>
                <select name="status_mensalidade" class="form-select">
                    <option value="">Selecione...</option>
                    <option value="ATIVO" {{ (old('status_mensalidade', $data->status_mensalidade ?? '') == 'ATIVO') ? 'selected' : '' }}>Ativo</option>
                    <option value="INATIVO" {{ (old('status_mensalidade', $data->status_mensalidade ?? '') == 'INATIVO') ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>

            <div class="col-6 mb-3">
                <label for="biometria">Biometria</label>
                <input type="text" name="biometria" class="form-control" value="{{ old('biometria', $data->biometria ?? '') }}">
            </div>

            <div class="mt-2">
                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="{{ url('usuario') }}" class="btn btn-primary"> Voltar</a>
            </div>
        </form>
    </div>
@stop