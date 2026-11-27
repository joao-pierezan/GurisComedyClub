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
    <div class="col-md-4">
        <label for="usuario_id" class="form-label">Usuário</label>
        <select name="usuario_id" id="usuario_id" class="form-select" required>
            <option value="">Selecione um usuário</option>
            @foreach($usuarios as $usuario)
                <option value="{{ $usuario->id }}"
                    {{ (string) old('usuario_id', $ingresso->usuario_id ?? '') === (string) $usuario->id ? 'selected' : '' }}>
                    {{ $usuario->nome }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="show_id" class="form-label">Show</label>
        <select name="show_id" id="show_id" class="form-select" required>
            <option value="">Selecione um show</option>
            @foreach($shows as $show)
                <option value="{{ $show->id }}"
                    {{ (string) old('show_id', $ingresso->show_id ?? '') === (string) $show->id ? 'selected' : '' }}>
                    {{ $show->titulo }} ({{ $show->data_hora->format('d/m/Y H:i') }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="espaco_id" class="form-label">Espaço (Opcional)</label>
        <select name="espaco_id" id="espaco_id" class="form-select">
            <option value="">Sem espaço reservado</option>
            @foreach($espacos as $espaco)
                <option value="{{ $espaco->id }}"
                    {{ (string) old('espaco_id', $ingresso->espaco_id ?? '') === (string) $espaco->id ? 'selected' : '' }}>
                    {{ $espaco->tipo->value }} #{{ $espaco->numero }} — {{ $espaco->descricao }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label for="tipo_ingresso" class="form-label">Tipo de Ingresso</label>
        <select name="tipo_ingresso" id="tipo_ingresso" class="form-select" required>
            @foreach($tipos as $tipo)
                <option value="{{ $tipo->value }}"
                    {{ old('tipo_ingresso', isset($ingresso->tipo_ingresso) ? $ingresso->tipo_ingresso->value : 'comum') === $tipo->value ? 'selected' : '' }}>
                    {{ strtoupper($tipo->value) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label for="valor" class="form-label">Valor (R$)</label>
        <input type="number" step="0.01" min="0" name="valor" id="valor" class="form-control"
               value="{{ old('valor', $ingresso->valor ?? '') }}" required>
    </div>

    <div class="col-md-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select" required>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}"
                    {{ old('status', isset($ingresso->status) ? $ingresso->status->value : 'em_negociacao') === $status->value ? 'selected' : '' }}>
                    {{ strtoupper($status->value) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label for="qr_code" class="form-label">QR Code (Opcional)</label>
        <input type="text" name="qr_code" id="qr_code" class="form-control" maxlength="255"
               placeholder="Gerado automaticamente se vazio"
               value="{{ old('qr_code', $ingresso->qr_code ?? '') }}">
    </div>

    <div class="col-md-6">
        <label for="data_reserva" class="form-label">Data da Reserva</label>
        <input type="datetime-local" name="data_reserva" id="data_reserva" class="form-control"
               value="{{ old('data_reserva', isset($ingresso->data_reserva) ? \Carbon\Carbon::parse($ingresso->data_reserva)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" required>
    </div>

    <div class="col-md-6">
        <label for="expira_em" class="form-label">Expira em (Opcional)</label>
        <input type="datetime-local" name="expira_em" id="expira_em" class="form-control"
               value="{{ old('expira_em', isset($ingresso->expira_em) ? \Carbon\Carbon::parse($ingresso->expira_em)->format('Y-m-d\TH:i') : '') }}">
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-ouro">Salvar</button>
    <a href="{{ route('ingressos.index') }}" class="btn btn-outline-secondary text-light">Cancelar</a>
</div>
