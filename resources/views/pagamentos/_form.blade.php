<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="usuario_id" class="form-label text-secondary">Usuário / Cliente *</label>
        <select id="usuario_id" name="usuario_id" class="form-select @error('usuario_id') is-invalid @enderror" required>
            <option value="">Selecione o cliente...</option>
            @foreach($usuarios as $usuario)
                <option value="{{ $usuario->id }}"
                        @selected(old('usuario_id', $pagamento->usuario_id) == $usuario->id)>
                    {{ $usuario->nome }} ({{ $usuario->email }})
                </option>
            @endforeach
        </select>
        @error('usuario_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="origem" class="form-label text-secondary">Origem do Pagamento *</label>
        <select id="origem" name="origem" class="form-select @error('origem') is-invalid @enderror" required>
            <option value="">Selecione...</option>
            @foreach($origens as $origem)
                <option value="{{ $origem->value }}"
                        @selected(old('origem', $pagamento->origem?->value) === $origem->value)>
                    {{ $origem->label() }}
                </option>
            @endforeach
        </select>
        @error('origem') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="ingresso_reserva_id" class="form-label text-secondary">Ingresso / Reserva (opcional)</label>
        <select id="ingresso_reserva_id" name="ingresso_reserva_id" class="form-select @error('ingresso_reserva_id') is-invalid @enderror">
            <option value="">Nenhum</option>
            @foreach($ingressos as $ingresso)
                <option value="{{ $ingresso->id }}"
                        @selected(old('ingresso_reserva_id', $pagamento->ingresso_reserva_id) == $ingresso->id)>
                    Reserva #{{ $ingresso->id }}
                    @if($ingresso->show) — {{ $ingresso->show->titulo }} @endif
                    @if($ingresso->usuario) ({{ $ingresso->usuario->nome }}) @endif
                    @if($ingresso->qr_code) [{{ \Illuminate\Support\Str::limit($ingresso->qr_code, 8, '') }}] @endif
                </option>
            @endforeach
        </select>
        @error('ingresso_reserva_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="plano_id" class="form-label text-secondary">Plano de Sócio (opcional)</label>
        <select id="plano_id" name="plano_id" class="form-select @error('plano_id') is-invalid @enderror">
            <option value="">Nenhum</option>
            @foreach($planos as $plano)
                <option value="{{ $plano->id }}"
                        @selected(old('plano_id', $pagamento->plano_id) == $plano->id)>
                    {{ $plano->nome }} (R$ {{ number_format((float) $plano->valor_mensal, 2, ',', '.') }})
                </option>
            @endforeach
        </select>
        @error('plano_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="metodo_pagamento" class="form-label text-secondary">Método de Pagamento *</label>
        <select id="metodo_pagamento" name="metodo_pagamento" class="form-select @error('metodo_pagamento') is-invalid @enderror" required>
            <option value="">Selecione...</option>
            @foreach($metodos as $metodo)
                <option value="{{ $metodo->value }}"
                        @selected(old('metodo_pagamento', $pagamento->metodo_pagamento?->value) === $metodo->value)>
                    {{ $metodo->label() }}
                </option>
            @endforeach
        </select>
        @error('metodo_pagamento') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="valor" class="form-label text-secondary">Valor (R$) *</label>
        <input type="number" step="0.01" min="0" id="valor" name="valor"
               class="form-control @error('valor') is-invalid @enderror"
               value="{{ old('valor', $pagamento->valor) }}" placeholder="0.00" required>
        @error('valor') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label text-secondary">Status *</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach($statuses as $status)
                <option value="{{ $status->value }}"
                        @selected(old('status', $pagamento->status?->value ?? \App\Enums\StatusPagamento::PAGO->value) === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <label for="data_pagamento" class="form-label text-secondary">Data e Hora</label>
        <input type="datetime-local" id="data_pagamento" name="data_pagamento"
               class="form-control @error('data_pagamento') is-invalid @enderror"
               value="{{ old('data_pagamento', $pagamento->data_pagamento ? $pagamento->data_pagamento->format('Y-m-d\TH:i') : ($pagamento->exists ? '' : now()->format('Y-m-d\TH:i'))) }}">
        @error('data_pagamento') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="numero_nf" class="form-label text-secondary">Número da Nota Fiscal</label>
        <input type="text" id="numero_nf" name="numero_nf" maxlength="50"
               class="form-control @error('numero_nf') is-invalid @enderror"
               value="{{ old('numero_nf', $pagamento->numero_nf) }}" placeholder="Ex: NF-2026001">
        @error('numero_nf') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="link_nf" class="form-label text-secondary">Link da Nota Fiscal (URL)</label>
        <input type="url" id="link_nf" name="link_nf" maxlength="255"
               class="form-control @error('link_nf') is-invalid @enderror"
               value="{{ old('link_nf', $pagamento->link_nf) }}" placeholder="https://...">
        @error('link_nf') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
