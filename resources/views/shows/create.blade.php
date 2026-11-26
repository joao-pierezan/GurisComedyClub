@extends('main')
@section('titulo', 'Novo Show — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Cadastrar Novo Show</h1>
        <p class="small text-secondary mb-0">Campos com * são obrigatórios.</p>
    </div>
    <a href="{{ route('shows.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Shows</a>
</div>

<div class="card card-taverna p-4 mb-5" style="max-width: 900px;">
    <form action="{{ route('shows.store') }}" method="POST">
        @csrf
        @include('shows._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-ouro px-4">Salvar Show</button>
            <a href="{{ route('shows.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
        </div>
    </form>
</div>
@stop
