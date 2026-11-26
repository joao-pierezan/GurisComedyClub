@extends('main')
@section('titulo', 'Editar Pagamento #' . $pagamento->id . ' — Guris Comedy Club')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Editar Pagamento #{{ $pagamento->id }}</h1>
        <p class="small text-secondary mb-0">Atualize os dados financeiros ou Nota Fiscal deste pagamento.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pagamentos.show', $pagamento) }}" class="btn btn-outline-info btn-sm">Detalhes</a>
        <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary btn-sm text-light">Voltar para Pagamentos</a>
    </div>
</div>

<div class="card card-taverna p-4 mb-5" style="max-width: 860px;">
    <form action="{{ route('pagamentos.update', $pagamento) }}" method="POST">
        @csrf
        @method('PUT')
        @include('pagamentos._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-ouro px-4">Atualizar Pagamento</button>
            <a href="{{ route('pagamentos.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
        </div>
    </form>
</div>
@stop
