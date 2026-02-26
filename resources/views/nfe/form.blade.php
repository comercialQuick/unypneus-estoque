@extends('layouts.app')
@section('title', ($item->exists ? 'Editar' : 'Nova') . ' NF-e - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('nfe.index') }}">Notas Fiscais</a></li>
    <li class="breadcrumb-item active">{{ $item->exists ? 'Editar' : 'Nova' }}</li>
@endsection
@section('content')
<div class="page-header"><h4><i class="bi bi-file-earmark-text-fill me-2"></i>{{ $item->exists ? 'Editar' : 'Nova' }} NF-e</h4></div>

<div class="card"><div class="card-body">
<form action="{{ $item->exists ? route('nfe.update', $item) : route('nfe.store') }}" method="POST">
@csrf @if($item->exists) @method('PUT') @endif

<h6 class="fw-bold text-muted mb-3">Dados da Nota</h6>
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Chave de Acesso (44 dígitos)</label><input type="text" name="access_key" class="form-control" value="{{ old('access_key', $item->access_key) }}" maxlength="44"></div>
<div class="col-md-2"><label class="form-label fw-semibold">Número *</label><input type="text" name="number" class="form-control" value="{{ old('number', $item->number) }}" required></div>
<div class="col-md-1"><label class="form-label fw-semibold">Série</label><input type="text" name="series" class="form-control" value="{{ old('series', $item->series) }}"></div>
<div class="col-md-3"><label class="form-label fw-semibold">Fornecedor *</label>
<select name="supplier_id" class="form-select" required>
<option value="">-- Selecione --</option>
@foreach($suppliers as $s)<option value="{{ $s->id }}" {{ old('supplier_id', $item->supplier_id) == $s->id ? 'selected' : '' }}>{{ $s->display_name }}</option>@endforeach
</select></div>
</div>

<div class="row g-3 mt-1">
<div class="col-md-3"><label class="form-label fw-semibold">Data Emissão</label><input type="date" name="issue_datetime" class="form-control" value="{{ old('issue_datetime', $item->issue_datetime?->format('Y-m-d')) }}"></div>
<div class="col-md-3"><label class="form-label fw-semibold">Data Compra</label><input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', $item->purchase_date?->format('Y-m-d')) }}"></div>
</div>

<h6 class="fw-bold text-muted mb-3 mt-4">Valores</h6>
<div class="row g-3">
<div class="col-md-2"><label class="form-label fw-semibold">V. Produtos</label><input type="number" step="0.01" name="v_prod" class="form-control" value="{{ old('v_prod', $item->v_prod) }}"></div>
<div class="col-md-2"><label class="form-label fw-semibold">V. NF</label><input type="number" step="0.01" name="v_nf" class="form-control" value="{{ old('v_nf', $item->v_nf) }}"></div>
<div class="col-md-2"><label class="form-label fw-semibold">V. Frete</label><input type="number" step="0.01" name="v_frete" class="form-control" value="{{ old('v_frete', $item->v_frete) }}"></div>
<div class="col-md-2"><label class="form-label fw-semibold">V. Seguro</label><input type="number" step="0.01" name="v_seg" class="form-control" value="{{ old('v_seg', $item->v_seg) }}"></div>
<div class="col-md-2"><label class="form-label fw-semibold">V. Desconto</label><input type="number" step="0.01" name="v_desc" class="form-control" value="{{ old('v_desc', $item->v_desc) }}"></div>
<div class="col-md-2"><label class="form-label fw-semibold">V. Outros</label><input type="number" step="0.01" name="v_outro" class="form-control" value="{{ old('v_outro', $item->v_outro) }}"></div>
</div>
<div class="row g-3 mt-1">
<div class="col-md-3"><label class="form-label fw-semibold">V. ICMS</label><input type="number" step="0.01" name="v_icms" class="form-control" value="{{ old('v_icms', $item->v_icms) }}"></div>
<div class="col-md-3"><label class="form-label fw-semibold">V. IPI</label><input type="number" step="0.01" name="v_ipi" class="form-control" value="{{ old('v_ipi', $item->v_ipi) }}"></div>
<div class="col-md-3"><label class="form-label fw-semibold">V. PIS</label><input type="number" step="0.01" name="v_pis" class="form-control" value="{{ old('v_pis', $item->v_pis) }}"></div>
<div class="col-md-3"><label class="form-label fw-semibold">V. COFINS</label><input type="number" step="0.01" name="v_cofins" class="form-control" value="{{ old('v_cofins', $item->v_cofins) }}"></div>
</div>

<h6 class="fw-bold text-muted mb-3 mt-4">Transporte</h6>
<div class="row g-3">
<div class="col-md-3"><label class="form-label fw-semibold">Modalidade Frete</label>
<select name="freight_mode" class="form-select">
<option value="">-- Selecione --</option>
<option value="CIF" {{ old('freight_mode', $item->freight_mode) === 'CIF' ? 'selected' : '' }}>CIF (Remetente)</option>
<option value="FOB" {{ old('freight_mode', $item->freight_mode) === 'FOB' ? 'selected' : '' }}>FOB (Destinatário)</option>
<option value="TERCEIROS" {{ old('freight_mode', $item->freight_mode) === 'TERCEIROS' ? 'selected' : '' }}>Terceiros</option>
<option value="SEM_FRETE" {{ old('freight_mode', $item->freight_mode) === 'SEM_FRETE' ? 'selected' : '' }}>Sem Frete</option>
</select></div>
<div class="col-md-4"><label class="form-label fw-semibold">Transportadora</label>
<select name="carrier_id" class="form-select">
<option value="">-- Nenhuma --</option>
@foreach($carriers as $c)<option value="{{ $c->id }}" {{ old('carrier_id', $item->carrier_id) == $c->id ? 'selected' : '' }}>{{ $c->display_name }}</option>@endforeach
</select></div>
<div class="col-md-5"><label class="form-label fw-semibold">CT-e</label><input type="text" name="cte_number" class="form-control" value="{{ old('cte_number', $item->cte_number) }}"></div>
</div>

<div class="row g-3 mt-1">
<div class="col-12"><label class="form-label fw-semibold">Observações</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $item->notes) }}</textarea></div>
</div>

<div class="mt-4 d-flex gap-2">
<button type="submit" class="btn btn-uny"><i class="bi bi-check-lg me-1"></i> Salvar</button>
<a href="{{ route('nfe.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div></form></div></div>
@endsection
