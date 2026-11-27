@extends('main')
@section('conteudo')
<main class="container my-5 flex-grow-1">
    <div class="mb-4">
        <h1 class="h3 secao-titulo mb-1">Editar Show</h1>
        <p class="small text-secondary mb-0">Atualize os dados do show selecionado.</p>
    </div>

    <div class="card card-taverna p-4">
        <form action="{{ route('shows.update', $show) }}" method="POST">
            @csrf
            @method('PUT')
            @include('shows._form')
        </form>
    </div>
</main>
@stop
