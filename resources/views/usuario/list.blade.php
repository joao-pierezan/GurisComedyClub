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

<!-- TABELA DE DADOS -->
<div class="card card-taverna p-3">
    <div class="table-responsive">
        <table class="table table-taverna table-hover align-middle mb-0">
            <thead>
                <tr class="texto-ouro small text-uppercase">
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Data Nasc.</th>
                    <th scope="col">Nº Identificação</th>
                    <th scope="col">Endereço</th>
                    <th scope="col">Telefone</th>
                    <th scope="col">Email</th>
                    <th scope="col">Perfil</th>
                    <th scope="col">Mensalidade</th>
                    <th scope="col">Tipo Mens.</th>
                    <th scope="col">Biometria</th>
                    <th scope="col" class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dados as $item)
                    <tr>
                        <th scope="row" class="text-secondary">#{{ $item->id }}</th>
                        <td class="fw-bold text-light">{{ $item->nome }}</td>
                        <td class="text-secondary">{{ $item->data_nascimento }}</td>
                        <td class="text-secondary">{{ $item->numero_identificacao }}</td>
                        <td class="text-secondary">{{ $item->endereco }}</td>
                        <td class="text-secondary">{{ $item->telefone }}</td>
                        <td class="text-secondary">{{ $item->email }}</td>
                        <td>
                            <span class="badge bg-dark border border-secondary texto-ouro">
                                {{ $item->tipo_perfil }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $item->status_mensalidade == 'ATIVO' ? 'bg-success text-dark' : 'bg-secondary text-light' }}">
                                {{ $item->status_mensalidade ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="text-secondary">{{ \App\Enums\TipoMensalidade::tryFrom((string) $item->tipo_mensalidade)?->label() ?? '—' }}</td>
                        <td class="text-secondary">{{ $item->biometria }}</td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('usuario.edit', $item->id) }}" class="btn btn-outline-warning btn-sm" title="Editar">Editar</a>
                                <form action="{{ route('usuario.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Deseja realmente excluir?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir">Deletar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="text-center text-secondary py-4">Nenhum usuário encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop