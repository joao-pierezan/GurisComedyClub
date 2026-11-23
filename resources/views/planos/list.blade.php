@extends('main')
@section('titulo', 'Planos VIP')
@section('conteudo')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Planos VIP</h1>
        <p class="small text-secondary mb-0">Assinaturas mensais e benefícios para os sócios do clube.</p>
    </div>
    <a href="{{ route('planos.create') }}" class="btn btn-ouro">+ Novo Plano</a>
</div>

{{-- BUSCA: envia para PlanoController@search --}}
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('planos.search') }}" method="POST" class="row g-2 align-items-center">
        @csrf
        <div class="col-12 col-md-6">
            <input type="text" name="valor" value="{{ request('valor') }}" class="form-control" placeholder="Pesquisar pelo nome do plano...">
        </div>
        <div class="col-12 col-md-3">
            <select name="camarote" class="form-select">
                <option value="">Camarote: todos</option>
                <option value="1" @selected(request('camarote') === '1')>Com camarote</option>
                <option value="0" @selected(request('camarote') === '0')>Sem camarote</option>
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Buscar</button>
            @if(request()->isMethod('post'))
                <a href="{{ route('planos.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
            @endif
        </div>
    </form>
</div>

{{-- VITRINE: um card por plano --}}
<div class="row g-4 mb-5">
    @forelse($dados as $plano)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card card-taverna h-100 overflow-hidden">

                {{-- Imagem do upload (ou um ícone, se o plano não tiver imagem) --}}
                @if($plano->imagem)
                    <img src="{{ asset('storage/' . $plano->imagem) }}" alt="Imagem do plano {{ $plano->nome }}"
                         class="card-img-top" style="height: 180px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center texto-ouro" style="height: 180px; background-color: #26211d;">
                        <i class="bi bi-gem fs-1"></i>
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <h2 class="h5 titulo-serif texto-ouro mb-0">{{ str_replace('_', ' ', $plano->nome) }}</h2>
                        @if($plano->permite_camarote)
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Camarote</span>
                        @endif
                    </div>

                    <p class="fs-4 fw-bold mb-2">
                        R$ {{ number_format($plano->valor_mensal, 2, ',', '.') }}
                        <span class="fs-6 fw-normal text-secondary">/mês</span>
                    </p>

                    {{-- Benefícios: cada linha digitada vira um item da lista --}}
                    <ul class="small text-secondary ps-3 flex-grow-1">
                        @foreach(preg_split('/\r\n|\n/', $plano->descricao) as $beneficio)
                            @if(trim($beneficio) !== '')
                                <li>{{ $beneficio }}</li>
                            @endif
                        @endforeach
                    </ul>

                    {{-- Relacionamento 1:N: quantidade de sócios neste plano --}}
                    <p class="small mb-3">
                        <i class="bi bi-people-fill texto-ouro"></i> {{ $plano->usuarios_count }} sócio(s) neste plano
                    </p>

                    <div class="d-flex gap-2">
                        <a href="{{ route('planos.edit', $plano->id) }}" class="btn btn-outline-warning btn-sm flex-fill">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <form action="{{ route('planos.destroy', $plano->id) }}" method="POST" class="flex-fill"
                              onsubmit="return confirm('Deseja realmente excluir este plano? Os sócios dele ficarão sem plano.')">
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
            <div class="card card-taverna p-4 text-center text-secondary">Nenhum plano encontrado.</div>
        </div>
    @endforelse
</div>
@stop
