@extends('main')
@section('titulo', 'Catálogo de Apresentações')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Catálogo de Apresentações</h1>
        <p class="small text-secondary mb-0">Os números de cada comediante nos shows do clube.</p>
    </div>
    <a href="{{ route('apresentacoes.create') }}" class="btn btn-ouro">+ Nova Apresentação</a>
</div>

{{-- BUSCA: título + selects de show e comediante (dados dos relacionamentos) --}}
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('apresentacoes.search') }}" method="POST" class="row g-2 align-items-center">
        @csrf
        <div class="col-12 col-md-4">
            <input type="text" name="valor" value="{{ request('valor') }}" class="form-control" placeholder="Pesquisar pelo título...">
        </div>
        <div class="col-12 col-md-3">
            <select name="show_id" class="form-select">
                <option value="">Todos os shows</option>
                @foreach($shows as $show)
                    <option value="{{ $show->id }}" @selected(request('show_id') == $show->id)>{{ $show->titulo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3">
            <select name="comediante_id" class="form-select">
                <option value="">Todos os comediantes</option>
                @foreach($comediantes as $comediante)
                    <option value="{{ $comediante->id }}" @selected(request('comediante_id') == $comediante->id)>{{ $comediante->nome }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Buscar</button>
            @if(request()->isMethod('post'))
                <a href="{{ route('apresentacoes.index') }}" class="btn btn-outline-secondary text-light" title="Limpar busca">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- CATÁLOGO: um card por apresentação --}}
<div class="row g-4 mb-5">
    @forelse($dados as $item)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-taverna h-100 overflow-hidden">

                @if($item->imagem)
                    <img src="{{ asset('storage/' . $item->imagem) }}" alt="Foto da apresentação {{ $item->titulo }}"
                         class="card-img-top" style="height: 200px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center texto-ouro" style="height: 200px; background-color: #26211d;">
                        <i class="bi bi-mic-fill fs-1"></i>
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    {{-- Relacionamento: nome do show em vez do show_id --}}
                    <span class="badge bg-dark border border-secondary texto-ouro align-self-start mb-2">
                        {{ $item->show->titulo ?? 'Show removido' }}
                    </span>

                    <h2 class="h5 titulo-serif mb-1">{{ $item->titulo }}</h2>

                    {{-- Relacionamento: nome do comediante em vez do comediante_id --}}
                    <p class="small texto-ouro mb-2">
                        <i class="bi bi-person-fill"></i> {{ $item->comediante->nome ?? 'Comediante removido' }}
                    </p>

                    <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($item->descricao, 140) }}</p>

                    <div class="d-flex flex-wrap gap-3 small text-secondary mb-3">
                        <span><i class="bi bi-clock"></i> {{ $item->duracao_minutos }} min</span>
                        @if($item->show)
                            <span><i class="bi bi-calendar-event"></i> {{ $item->show->data_hora->format('d/m/Y H:i') }}</span>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('apresentacoes.edit', $item->id) }}" class="btn btn-outline-warning btn-sm flex-fill">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <form action="{{ route('apresentacoes.destroy', $item->id) }}" method="POST" class="flex-fill"
                              onsubmit="return confirm('Deseja realmente excluir esta apresentação?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-trash"></i> Deletar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-taverna p-4 text-center text-secondary">Nenhuma apresentação encontrada.</div>
        </div>
    @endforelse
</div>
@stop
