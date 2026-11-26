@extends('main')
@section('titulo', 'Editar Ingresso #' . $ingresso->id . ' — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Editar Ingresso #{{ $ingresso->id }}</h1>
        <p class="small text-secondary mb-0">Atualize os dados do ingresso ou reserva.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('ingressos.show', $ingresso) }}" class="btn btn-outline-info btn-sm">Detalhes</a>
        <a href="{{ route('ingressos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Ingressos</a>
    </div>
</div>

<div class="card card-taverna p-4 mb-5" style="max-width: 900px;">
    <form action="{{ route('ingressos.update', $ingresso) }}" method="POST">
        @csrf
        @method('PUT')
        @include('ingressos._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-ouro px-4">Atualizar Ingresso</button>
            <a href="{{ route('ingressos.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
        </div>
    </form>
</div>
@stop
