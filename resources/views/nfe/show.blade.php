@extends('layouts.app')
@section('title', 'NF-e #' . $nfe->number . ' - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('nfe.index') }}">Notas Fiscais</a></li>
    <li class="breadcrumb-item active">NF-e #{{ $nfe->number }}</li>
@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-file-earmark-text-fill me-2"></i>NF-e #{{ $nfe->number }}
        @if($nfe->is_received)<span class="badge bg-success ms-2">Recebida</span>@else<span class="badge bg-warning text-dark ms-2">Pendente</span>@endif
    </h4>
    <div class="d-flex gap-2">
        <a href="{{ route('nfe.edit', $nfe) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Editar</a>
        @if(!$nfe->is_received)
        <a href="{{ route('receipts.create', ['nfe_id' => $nfe->id]) }}" class="btn btn-success btn-sm"><i class="bi bi-box-arrow-in-down-left me-1"></i>Registrar Recebimento</a>
        @endif
    </div>
</div>

<div class="row g-3">
    {{-- Info Card --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header py-3">Dados da Nota</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted" style="width:40%">Chave de Acesso</td><td class="fw-semibold" style="word-break:break-all;font-size:.8rem;">{{ $nfe->access_key ?: '-' }}</td></tr>
                    <tr><td class="text-muted">Número / Série</td><td class="fw-semibold">{{ $nfe->number }} / {{ $nfe->series ?: '-' }}</td></tr>
                    <tr><td class="text-muted">Fornecedor</td><td class="fw-semibold">{{ $nfe->supplier->display_name ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Data Emissão</td><td>{{ $nfe->issue_datetime?->format('d/m/Y') ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Data Compra</td><td>{{ $nfe->purchase_date?->format('d/m/Y') ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Frete</td><td>{{ $nfe->freight_mode ?: '-' }} {{ $nfe->carrier ? '- '.$nfe->carrier->display_name : '' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    {{-- Values Card --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header py-3">Valores</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">V. Produtos</td><td class="fw-semibold">R$ {{ number_format($nfe->v_prod ?? 0, 2, ',', '.') }}</td></tr>
                    <tr><td class="text-muted">V. Frete</td><td>R$ {{ number_format($nfe->v_frete ?? 0, 2, ',', '.') }}</td></tr>
                    <tr><td class="text-muted">V. ICMS</td><td>R$ {{ number_format($nfe->v_icms ?? 0, 2, ',', '.') }}</td></tr>
                    <tr><td class="text-muted">V. IPI</td><td>R$ {{ number_format($nfe->v_ipi ?? 0, 2, ',', '.') }}</td></tr>
                    <tr><td class="text-muted">V. PIS / COFINS</td><td>R$ {{ number_format($nfe->v_pis ?? 0, 2, ',', '.') }} / R$ {{ number_format($nfe->v_cofins ?? 0, 2, ',', '.') }}</td></tr>
                    <tr class="border-top"><td class="text-muted fw-bold">V. Total NF</td><td class="fw-bold fs-5" style="color:#0A1F5C;">R$ {{ number_format($nfe->v_nf ?? 0, 2, ',', '.') }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Items --}}
<div class="card mt-3">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-1"></i> Itens da NF-e ({{ $nfe->items->count() }})</span>
        <button class="btn btn-sm btn-uny" data-bs-toggle="collapse" data-bs-target="#addItemForm"><i class="bi bi-plus-lg me-1"></i>Adicionar Item</button>
    </div>

    {{-- Add Item Form --}}
    <div class="collapse" id="addItemForm">
        <div class="card-body border-bottom bg-light">
            <form action="{{ route('nfe.items.store', $nfe) }}" method="POST">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4"><label class="form-label fw-semibold" style="font-size:.8rem;">Descrição *</label><input type="text" name="description" class="form-control form-control-sm" required></div>
                    <div class="col-md-3"><label class="form-label fw-semibold" style="font-size:.8rem;">Pneu (catálogo)</label>
                    <select name="tire_id" class="form-select form-select-sm"><option value="">-- Nenhum --</option>
                    @foreach($tires as $t)<option value="{{ $t->id }}">{{ $t->full_name }}</option>@endforeach
                    </select></div>
                    <div class="col-md-1"><label class="form-label fw-semibold" style="font-size:.8rem;">NCM</label><input type="text" name="ncm" class="form-control form-control-sm"></div>
                    <div class="col-md-1"><label class="form-label fw-semibold" style="font-size:.8rem;">CFOP</label><input type="text" name="cfop" class="form-control form-control-sm"></div>
                    <div class="col-md-1"><label class="form-label fw-semibold" style="font-size:.8rem;">Qtd *</label><input type="number" step="0.001" name="quantity" class="form-control form-control-sm" required></div>
                    <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem;">Preço Unit. *</label><input type="number" step="0.01" name="unit_price" class="form-control form-control-sm" required></div>
                </div>
                <div class="row g-2 mt-1">
                    <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem;">Cód. Fornecedor</label><input type="text" name="supplier_product_code" class="form-control form-control-sm"></div>
                    <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem;">EAN</label><input type="text" name="ean" class="form-control form-control-sm"></div>
                    <div class="col-md-1"><label class="form-label fw-semibold" style="font-size:.8rem;">Unid.</label><input type="text" name="unit" class="form-control form-control-sm" value="UN"></div>
                    <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem;">V. ICMS</label><input type="number" step="0.01" name="v_icms" class="form-control form-control-sm"></div>
                    <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem;">V. IPI</label><input type="number" step="0.01" name="v_ipi" class="form-control form-control-sm"></div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead><tr><th class="ps-3">#</th><th>Descrição</th><th>Pneu</th><th>NCM</th><th>CFOP</th><th class="text-end">Qtd</th><th class="text-end">Preço Unit.</th><th class="text-end">Total</th><th class="text-end pe-3">Ações</th></tr></thead>
                <tbody>
                @forelse($nfe->items as $i => $item)
                <tr>
                    <td class="ps-3">{{ $i + 1 }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->tire ? $item->tire->full_name : '-' }}</td>
                    <td>{{ $item->ncm ?: '-' }}</td>
                    <td>{{ $item->cfop ?: '-' }}</td>
                    <td class="text-end">{{ number_format($item->quantity, 0, ',', '.') }}</td>
                    <td class="text-end">R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                    <td class="text-end fw-semibold">R$ {{ number_format($item->total, 2, ',', '.') }}</td>
                    <td class="text-end pe-3">
                        <form action="{{ route('nfe.items.destroy', [$nfe, $item]) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover item?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-3">Nenhum item adicionado</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Receipts --}}
@if($nfe->receipts->count())
<div class="card mt-3">
    <div class="card-header py-3"><i class="bi bi-box-arrow-in-down-left me-1"></i> Recebimentos</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th class="ps-3">#</th><th>Data</th><th>Depósito</th><th>Recebido por</th><th class="text-end pe-3">Ações</th></tr></thead>
                <tbody>
                @foreach($nfe->receipts as $r)
                <tr>
                    <td class="ps-3">{{ $r->id }}</td>
                    <td>{{ $r->receipt_date?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $r->warehouse->name ?? '-' }}</td>
                    <td>{{ $r->receivedBy->name ?? '-' }}</td>
                    <td class="text-end pe-3"><a href="{{ route('receipts.show', $r) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection
