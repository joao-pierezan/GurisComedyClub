<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="usuario_id" class="form-label text-secondary">Usuário *</label>
        <select id="usuario_id" name="usuario_id" required
                class="form-select @error('usuario_id') is-invalid @enderror">
            <option value="">Selecione o usuário...</option>
            @foreach($usuarios as $usuario)
                <option value="{{ $usuario->id }}"
                        @selected(old('usuario_id', $ingresso->usuario_id) == $usuario->id)>
                    {{ $usuario->nome }} ({{ $usuario->email }})
                </option>
            @endforeach
        </select>
        @error('usuario_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="show_id" class="form-label text-secondary">Show *</label>
        <select id="show_id" name="show_id" required
                class="form-select @error('show_id') is-invalid @enderror">
            <option value="">Selecione o show...</option>
            @foreach($shows as $show)
                <option value="{{ $show->id }}"
                        @selected(old('show_id', $ingresso->show_id) == $show->id)>
                    {{ $show->titulo }} — {{ $show->data_hora->format('d/m/Y H:i') }}
                </option>
            @endforeach
        </select>
        @error('show_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="tipo_ingresso" class="form-label text-secondary">Tipo de Ingresso *</label>
        <select id="tipo_ingresso" name="tipo_ingresso" required
                class="form-select @error('tipo_ingresso') is-invalid @enderror">
            @foreach($tipos as $tipo)
                <option value="{{ $tipo->value }}"
                        @selected(old('tipo_ingresso', $ingresso->tipo_ingresso?->value) === $tipo->value)>
                    {{ $tipo->label() }}
                </option>
            @endforeach
        </select>
        @error('tipo_ingresso') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="espaco_id" class="form-label text-secondary">Espaço (Mesa/Camarote)</label>
        <select id="espaco_id" name="espaco_id"
                class="form-select @error('espaco_id') is-invalid @enderror">
            <option value="">Sem espaço reservado</option>
            @foreach($espacos as $espaco)
                <option value="{{ $espaco->id }}"
                        @selected(old('espaco_id', $ingresso->espaco_id) == $espaco->id)>
                    {{ $espaco->tipo->value }} #{{ $espaco->numero }} (cap. {{ $espaco->capacidade }})
                </option>
            @endforeach
        </select>
        @error('espaco_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="valor" class="form-label text-secondary">Valor (R$) *</label>
        <input type="number" step="0.01" min="0" id="valor" name="valor" required
               class="form-control @error('valor') is-invalid @enderror"
               value="{{ old('valor', $ingresso->valor) }}" placeholder="50.00">
        @error('valor') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <label for="status" class="form-label text-secondary">Status *</label>
        <select id="status" name="status" required
                class="form-select @error('status') is-invalid @enderror">
            @foreach($statuses as $status)
                <option value="{{ $status->value }}"
                        @selected(old('status', $ingresso->status?->value ?? \App\Enums\StatusIngresso::EM_NEGOCIACAO->value) === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="data_reserva" class="form-label text-secondary">Data da Reserva *</label>
        <input type="datetime-local" id="data_reserva" name="data_reserva" required
               class="form-control @error('data_reserva') is-invalid @enderror"
               value="{{ old('data_reserva', $ingresso->data_reserva ? $ingresso->data_reserva->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
        @error('data_reserva') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="expira_em" class="form-label text-secondary">Expira Em</label>
        <input type="datetime-local" id="expira_em" name="expira_em"
               class="form-control @error('expira_em') is-invalid @enderror"
               value="{{ old('expira_em', $ingresso->expira_em ? $ingresso->expira_em->format('Y-m-d\TH:i') : '') }}">
        @error('expira_em') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label for="qr_code" class="form-label text-secondary">QR Code</label>
        <input type="text" id="qr_code" name="qr_code" maxlength="255"
               class="form-control @error('qr_code') is-invalid @enderror"
               value="{{ old('qr_code', $ingresso->qr_code) }}"
               placeholder="Gerado automaticamente se vazio">
        @error('qr_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
