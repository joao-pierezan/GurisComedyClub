@extends('main')
@section('titulo', isset($data->id) && $data->id ? 'Editar Usuário' : 'Novo Usuário')
@section('conteudo')

@php
    if (!empty($data->id)) {
        $action = route('usuario.update', $data->id);
    } else {
        $action = route('usuario.store');
    }
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">{{ !empty($data->id) ? 'Editar Usuário' : 'Cadastrar Novo Usuário' }}</h1>
        <p class="small text-secondary mb-0">Preencha os campos abaixo com as informações do perfil.</p>
    </div>
    <a href="{{ url('usuarios') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Usuários</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card card-taverna p-4" style="max-width: 900px;">
    <form action="{{ $action }}" method="POST">
        @csrf
        @if (!empty($data->id))
            @method('PUT')
        @endif

        <input type="hidden" name="id" value="{{ old('id', $data->id ?? '') }}">

        <div class="row g-3 mb-3">
            <!-- Nome -->
            <div class="col-md-6">
                <label for="nome" class="form-label text-secondary">Nome *</label>
                <input type="text" name="nome" id="nome" class="form-control" value="{{ old('nome', $data->nome ?? '') }}" required>
            </div>

            <!-- Data de Nascimento -->
            <div class="col-md-6">
                <label for="data_nascimento" class="form-label text-secondary">Data de Nascimento *</label>
                <input type="date" name="data_nascimento" id="data_nascimento" class="form-control" value="{{ old('data_nascimento', $data->data_nascimento ?? '') }}" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <!-- Número de Identificação -->
            <div class="col-md-6">
                <label for="numero_identificacao" class="form-label text-secondary">Número de Identificação</label>
                <input type="text" name="numero_identificacao" id="numero_identificacao" class="form-control" value="{{ old('numero_identificacao', $data->numero_identificacao ?? '') }}">
            </div>

            <!-- Telefone -->
            <div class="col-md-6">
                <label for="telefone" class="form-label text-secondary">Telefone *</label>
                <input type="text" name="telefone" id="telefone" class="form-control" value="{{ old('telefone', $data->telefone ?? '') }}" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <!-- Endereço -->
            <div class="col-md-12">
                <label for="endereco" class="form-label text-secondary">Endereço</label>
                <input type="text" name="endereco" id="endereco" class="form-control" value="{{ old('endereco', $data->endereco ?? '') }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <!-- Email -->
            <div class="col-md-6">
                <label for="email" class="form-label text-secondary">Email *</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $data->email ?? '') }}" required>
            </div>

            <!-- Senha -->
            <div class="col-md-6">
                <label for="password" class="form-label text-secondary">Senha {{ empty($data->id) ? '*' : '' }}</label>
                <input type="password" name="password" id="password" class="form-control" {{ empty($data->id) ? 'required' : '' }} placeholder="{{ !empty($data->id) ? 'Deixe em branco para manter a senha' : '' }}">
            </div>
        </div>

        <div class="row g-3 mb-4">
            <!-- Tipo Perfil -->
            <div class="col-md-4">
                <label for="tipo_perfil" class="form-label text-secondary">Tipo Perfil *</label>
                <select name="tipo_perfil" id="tipo_perfil" class="form-select" required>
                    <option value="">Selecione...</option>
                    <option value="ESPECTADOR" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'ESPECTADOR') ? 'selected' : '' }}>Espectador</option>
                    <option value="SOCIO" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'SOCIO') ? 'selected' : '' }}>Sócio</option>
                    <option value="COMEDIANTE" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'COMEDIANTE') ? 'selected' : '' }}>Comediante</option>
                    <option value="FUNCIONARIO" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'FUNCIONARIO') ? 'selected' : '' }}>Funcionário</option>
                    <option value="ADMIN" {{ (old('tipo_perfil', $data->tipo_perfil ?? '') == 'ADMIN') ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <!-- Tipo Mensalidade -->
            <div class="col-md-4">
                <label for="tipo_mensalidade" class="form-label text-secondary">Tipo Mensalidade *</label>
                <select name="tipo_mensalidade" id="tipo_mensalidade" class="form-select" required>
                    @foreach(\App\Enums\TipoMensalidade::cases() as $tipo)
                        <option value="{{ $tipo->value }}" {{ old('tipo_mensalidade', $data->tipo_mensalidade ?? 'MENSAL') == $tipo->value ? 'selected' : '' }}>{{ $tipo->label() }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Mensalidade -->
            <div class="col-md-4">
                <label for="status_mensalidade" class="form-label text-secondary">Status Mensalidade</label>
                <select name="status_mensalidade" id="status_mensalidade" class="form-select">
                    <option value="">Selecione...</option>
                    <option value="ATIVO" {{ (old('status_mensalidade', $data->status_mensalidade ?? '') == 'ATIVO') ? 'selected' : '' }}>Ativo</option>
                    <option value="INATIVO" {{ (old('status_mensalidade', $data->status_mensalidade ?? '') == 'INATIVO') ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>

            <!-- Biometria -->
            <div class="col-md-4">
                <label for="biometria" class="form-label text-secondary">Biometria</label>
                <input type="text" name="biometria" id="biometria" class="form-control" value="{{ old('biometria', $data->biometria ?? '') }}">
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-ouro px-4">Salvar</button>
            <a href="{{ route('usuario.index') }}" class="btn btn-outline-secondary text-light">Voltar</a>
        </div>
    </form>
</div>
@stop