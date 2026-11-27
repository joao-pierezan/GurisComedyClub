@extends('main')
@section('conteudo')
<main class="container my-5 flex-grow-1">
    <div class="mb-4">
        <h1 class="h3 secao-titulo mb-1">Novo Show</h1>
        <p class="small text-secondary mb-0">Cadastre um novo show na programação.</p>
    </div>

    <div class="card card-taverna p-4">
        <form action="{{ route('shows.store') }}" method="POST">
            @csrf
            @include('shows._form')
        </form>
    </div>
</main>
@stop
