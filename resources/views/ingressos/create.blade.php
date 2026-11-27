@extends('main')
@section('conteudo')
<main class="container my-5 flex-grow-1">
    <div class="mb-4">
        <h1 class="h3 secao-titulo mb-1">Novo Ingresso / Reserva</h1>
        <p class="small text-secondary mb-0">Emita um novo ingresso ou reserve um espaço para um show.</p>
    </div>

    <div class="card card-taverna p-4">
        <form action="{{ route('ingressos.store') }}" method="POST">
            @csrf
            @include('ingressos._form')
        </form>
    </div>
</main>
@stop
