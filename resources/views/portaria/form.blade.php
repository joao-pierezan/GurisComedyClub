@extends('main')
@section('titulo', isset($data->id) && $data->id ? 'Editar Entrada' : 'Nova Entrada')
@section('conteudo')

@php
    if (!empty($data->id)) {
        $action = route('portaria.update', $data->id);
    } else {
        $action = route('portaria.store');
    }
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">{{ !empty($data->id) ? 'Editar Entrada' : 'Cadastrar Nova Entrada' }}</h1>
        <p class="small text-secondary mb-0">Preencha os campos abaixo com as informações da entrada.</p>
    </div>
    <a href="{{ url('portarias') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Portaria</a>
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
            <!-- Usuário -->
            <div class="col-md-6">
                <label for="usuario_id" class="form-label text-secondary">Usuário *</label>
                <select name="usuario_id" id="usuario_id" class="form-select" required>
                    <option value="">Selecione o usuário...</option>
                    @foreach($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" {{ (old('usuario_id', $data->usuario_id ?? '') == $usuario->id) ? 'selected' : '' }}>
                            {{ $usuario->nome ?? $usuario->id }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Ingresso Reserva ID -->
            <div class="col-md-6">
                <label for="ingresso_reserva_id" class="form-label text-secondary">Reserva de Ingresso</label>
                <select name="ingresso_reserva_id" id="ingresso_reserva_id" class="form-select">
                    <option value="">Nenhuma / Selecione...</option>
                    @foreach($ingressosReservas as $reserva)
                        <option value="{{ $reserva->id }}" {{ (old('ingresso_reserva_id', $data->ingresso_reserva_id ?? '') == $reserva->id) ? 'selected' : '' }}>
                            Reserva #{{ $reserva->id }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <!-- Data e Hora de Acesso -->
            <div class="col-md-4">
                <label for="data_hora_acesso" class="form-label text-secondary">Data e Hora de Acesso *</label>
                <input type="datetime-local" name="data_hora_acesso" id="data_hora_acesso" class="form-control" value="{{ old('data_hora_acesso', isset($data->data_hora_acesso) ? date('Y-m-d\TH:i', strtotime($data->data_hora_acesso)) : '') }}" required>
            </div>

            <!-- Método de Leitura -->
            <div class="col-md-4">
                <label for="metodo_leitura" class="form-label text-secondary">Método de Leitura *</label>
                <select name="metodo_leitura" id="metodo_leitura" class="form-select" required>
                    <option value="">Selecione...</option>
                    <option value="QR" {{ (old('metodo_leitura', $data->metodo_leitura ?? '') == 'QR') ? 'selected' : '' }}>QR Code</option>
                    <option value="BIOMETRIA" {{ (old('metodo_leitura', $data->metodo_leitura ?? '') == 'BIOMETRIA') ? 'selected' : '' }}>Biometria</option>
                </select>
            </div>

            <!-- Local de Acesso -->
            <div class="col-md-4">
                <label for="local_acesso" class="form-label text-secondary">Local de Acesso *</label>
                <select name="local_acesso" id="local_acesso" class="form-select" required>
                    <option value="">Selecione...</option>
                    <option value="PUBLICO" {{ (old('local_acesso', $data->local_acesso ?? '') == 'PUBLICO') ? 'selected' : '' }}>Público</option>
                    <option value="CAMARIM" {{ (old('local_acesso', $data->local_acesso ?? '') == 'CAMARIM') ? 'selected' : '' }}>Camarim</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-ouro px-4">Salvar</button>
            <a href="{{ url('portarias') }}" class="btn btn-outline-secondary text-light">Voltar</a>
        </div>
    </form>
</div>
@stop