@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label for="titulo" class="form-label">Título do Show</label>
        <input type="text" name="titulo" id="titulo" class="form-control" maxlength="150"
               value="{{ old('titulo', $show->titulo ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label for="tipo" class="form-label">Tipo</label>
        <input type="text" name="tipo" id="tipo" class="form-control" maxlength="50"
               placeholder="Ex: Stand-up, Open Mic, Especial"
               value="{{ old('tipo', $show->tipo ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label for="data_hora" class="form-label">Data e Hora</label>
        <input type="datetime-local" name="data_hora" id="data_hora" class="form-control"
               value="{{ old('data_hora', isset($show->data_hora) ? $show->data_hora->format('Y-m-d\TH:i') : '') }}" required>
    </div>

    <div class="col-md-3">
        <label for="limite_pessoas" class="form-label">Limite de Pessoas</label>
        <input type="number" name="limite_pessoas" id="limite_pessoas" class="form-control" min="1"
               value="{{ old('limite_pessoas', $show->limite_pessoas ?? '') }}" required>
    </div>

    <div class="col-md-3">
        <label for="preco_base" class="form-label">Preço Base (R$)</label>
        <input type="number" step="0.01" min="0" name="preco_base" id="preco_base" class="form-control"
               value="{{ old('preco_base', $show->preco_base ?? '') }}" required>
    </div>

    <div class="col-md-2">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select" required>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}"
                    {{ old('status', isset($show->status) ? $show->status->value : 'AGENDADO') === $status->value ? 'selected' : '' }}>
                    {{ $status->value }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-ouro">Salvar</button>
    <a href="{{ route('shows.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
</div>
