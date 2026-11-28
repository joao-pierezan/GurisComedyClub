@extends('main')
@section('titulo', 'Listagem de Usuários')
@section('conteudo')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 secao-titulo mb-1">Listagem de Usuários</h1>
        <p class="small text-secondary mb-0">Gerencie os perfis, clientes e membros do clube.</p>
    </div>
    <a href="{{ route('usuario.create') }}" class="btn btn-ouro">+ Novo Usuário</a>
</div>

@if(session('sucesso'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('sucesso') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('erro'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('erro') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- BARRA DE PESQUISA E FILTRO -->
<div class="card card-taverna p-3 mb-4">
    <form action="{{ route('usuario.search') }}" method="POST" class="row g-2 align-items-center">
        @csrf
        <div class="col-md-3">
            <select name="tipo" class="form-select">
                <option value="nome" {{ request('tipo') == 'nome' ? 'selected' : '' }}>Nome</option>
                <option value="data_nascimento" {{ request('tipo') == 'data_nascimento' ? 'selected' : '' }}>Data de Nascimento</option>
                <option value="numero_identificacao" {{ request('tipo') == 'numero_identificacao' ? 'selected' : '' }}>Número de Identificação</option>
                <option value="endereco" {{ request('tipo') == 'endereco' ? 'selected' : '' }}>Endereço</option>
                <option value="telefone" {{ request('tipo') == 'telefone' ? 'selected' : '' }}>Telefone</option>
                <option value="email" {{ request('tipo') == 'email' ? 'selected' : '' }}>Email</option>
                <option value="tipo_perfil" {{ request('tipo') == 'tipo_perfil' ? 'selected' : '' }}>Tipo Perfil</option>
                <option value="status_mensalidade" {{ request('tipo') == 'status_mensalidade' ? 'selected' : '' }}>Status Mensalidade</option>
                <option value="tipo_mensalidade" {{ request('tipo') == 'tipo_mensalidade' ? 'selected' : '' }}>Tipo Mensalidade</option>
                <option value="biometria" {{ request('tipo') == 'biometria' ? 'selected' : '' }}>Biometria</option>
            </select>
        </div>
        <div class="col-md-6">
            <input type="text" name="valor" value="{{ request('valor') }}" placeholder="Pesquisar..." class="form-control">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-ouro w-100">Buscar</button>
            @if(request('valor') || request('tipo'))
                <a href="{{ route('usuario.index') }}" class="btn btn-outline-secondary text-light">Limpar</a>
            @endif
        </div>
    </form>
</div>

<!-- GRADE DE CARDS DE USUÁRIOS -->
<div class="row g-4">
    @forelse ($dados as $item)
        <div class="col-md-6 col-xl-4">
            <div class="card card-taverna h-100 p-3 d-flex flex-column justify-content-between">
                <div>
                    <!-- Cabeçalho do Card -->
                    <div class="d-flex justify-content-between align-items-start gap-2 pb-2 mb-3 border-bottom" style="border-color: var(--borda) !important;">
                        <div>
                            <span class="small text-secondary d-block">#{{ $item->id }}</span>
                            <h2 class="h5 titulo-serif text-light mb-0">{{ $item->nome }}</h2>
                        </div>
                        <span class="badge bg-dark border border-secondary texto-ouro">
                            {{ $item->tipo_perfil }}
                        </span>
                    </div>

                    <!-- Informações Principais -->
                    <div class="small mb-3">
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-secondary">Email:</span>
                            <span class="text-light text-break text-end">{{ $item->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-secondary">Telefone:</span>
                            <span class="text-light">{{ $item->telefone ?? 'Não informado' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-secondary">Nascimento:</span>
                            <span class="text-light">
                                {{ $item->data_nascimento ? \Carbon\Carbon::parse($item->data_nascimento)->format('d/m/Y') : 'Não informado' }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-secondary">Identificação:</span>
                            <span class="text-light">{{ $item->numero_identificacao ?? '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-secondary">Mensalidade:</span>
                            <span class="badge {{ $item->status_mensalidade == 'ATIVO' ? 'bg-success text-dark' : 'bg-secondary text-light' }}">
                                {{ $item->status_mensalidade ?? 'N/A' }}
                            </span>
                        </div>
                    </div>

                    <!-- Endereço e Biometria -->
                    <div class="small pt-2 border-top text-secondary" style="border-color: var(--borda) !important;">
                        <div class="mb-1">
                            <strong class="text-light fw-semibold">Endereço:</strong>
                            <span>{{ $item->endereco ?? 'Não informado' }}</span>
                        </div>
                        <div>
                            <strong class="text-light fw-semibold">Biometria:</strong>
                            <span>{{ $item->biometria ?? 'Não cadastrada' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Rodapé com Ações -->
                <div class="d-flex justify-content-end gap-2 pt-3 mt-3 border-top" style="border-color: var(--borda) !important;">
                    <a href="{{ route('usuario.edit', $item->id) }}" class="btn btn-outline-warning btn-sm" title="Editar">Editar</a>
                    <form action="{{ route('usuario.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir">Deletar</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-taverna p-5 text-center text-secondary">
                Nenhum usuário encontrado.
            </div>
        </div>
    @endforelse
</div>
@stop