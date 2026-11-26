@php
    $selecionados = collect(old('comediantes', $show->exists ? $show->comediantes->pluck('id')->all() : []))->map(fn ($id) => (int) $id);
@endphp

<input type="hidden" name="sincronizar_comediantes" value="1">

<div class="row g-3 mb-3">
    <div class="col-md-8">
        <label for="titulo" class="form-label text-secondary">Título do Show *</label>
        <input type="text" id="titulo" name="titulo" maxlength="150" required
               class="form-control @error('titulo') is-invalid @enderror"
               value="{{ old('titulo', $show->titulo) }}"
               placeholder="Ex.: Noite de Stand Up dos Guris">
        @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="tipo" class="form-label text-secondary">Tipo *</label>
        <input type="text" id="tipo" name="tipo" maxlength="50" list="sugestoes-tipos-show" required
               class="form-control @error('tipo') is-invalid @enderror"
               value="{{ old('tipo', $show->tipo) }}"
               placeholder="Ex.: Stand Up Solo">
        <datalist id="sugestoes-tipos-show">
            <option value="Stand Up Solo">
            <option value="Especial Convidados">
            <option value="Improviso">
            <option value="Open Mic">
            <option value="Stand Up">
        </datalist>
        @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="data_hora" class="form-label text-secondary">Data e Hora *</label>
        <input type="datetime-local" id="data_hora" name="data_hora" required
               class="form-control @error('data_hora') is-invalid @enderror"
               value="{{ old('data_hora', $show->data_hora ? $show->data_hora->format('Y-m-d\TH:i') : '') }}">
        @error('data_hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="limite_pessoas" class="form-label text-secondary">Limite de Pessoas *</label>
        <input type="number" id="limite_pessoas" name="limite_pessoas" min="1" required
               class="form-control @error('limite_pessoas') is-invalid @enderror"
               value="{{ old('limite_pessoas', $show->limite_pessoas ?? 100) }}">
        @error('limite_pessoas') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="preco_base" class="form-label text-secondary">Preço Base (R$) *</label>
        <input type="number" step="0.01" min="0" id="preco_base" name="preco_base" required
               class="form-control @error('preco_base') is-invalid @enderror"
               value="{{ old('preco_base', $show->preco_base) }}" placeholder="50.00">
        @error('preco_base') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-2">
        <label for="status" class="form-label text-secondary">Status *</label>
        <select id="status" name="status" required class="form-select @error('status') is-invalid @enderror">
            @foreach($statuses as $status)
                <option value="{{ $status->value }}"
                        @selected(old('status', $show->status?->value ?? \App\Enums\StatusShow::AGENDADO->value) === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4">
    <label class="form-label text-secondary">Comediantes Escalados (Line-up)</label>
    @if($comediantes->isEmpty())
        <div class="small text-secondary">Nenhum usuário com perfil COMEDIANTE cadastrado ainda.</div>
    @else
        <div class="row g-2 p-3 rounded border" style="border-color: var(--borda) !important; background-color: var(--bg);">
            @foreach($comediantes as $comediante)
                <div class="col-sm-6 col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="comediantes[]"
                               value="{{ $comediante->id }}"
                               id="comediante_{{ $comediante->id }}"
                               @checked($selecionados->contains($comediante->id))>
                        <label class="form-check-label small" for="comediante_{{ $comediante->id }}">
                            {{ $comediante->nome }}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="form-text text-secondary small">
            Opcional: vincula os comediantes ao show através da tabela de apresentações.
        </div>
    @endif
    @error('comediantes') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    @error('comediantes.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
</div>
