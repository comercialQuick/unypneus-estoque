@extends('layouts.app')
@section('title', 'Registrar Recebimento - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('nfe.show', $nfe) }}">NF-e #{{ $nfe->number }}</a></li>
    <li class="breadcrumb-item active">Recebimento</li>
@endsection
@section('content')
<div class="page-header"><h4><i class="bi bi-box-arrow-in-down-left me-2"></i>Registrar Recebimento — NF-e #{{ $nfe->number }}</h4></div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header py-3">Itens da NF-e</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th class="ps-3">Descrição</th><th class="text-end">Qtd</th><th class="text-end pe-3">Valor</th></tr></thead>
                        <tbody>
                        @foreach($nfe->items as $item)
                        <tr>
                            <td class="ps-3">{{ Str::limit($item->description, 40) }}<br><small class="text-muted">{{ $item->tire ? $item->tire->full_name : '' }}</small></td>
                            <td class="text-end">{{ number_format($item->quantity, 0, ',', '.') }}</td>
                            <td class="text-end pe-3">R$ {{ number_format($item->total, 2, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr class="border-top"><td class="ps-3 fw-bold">Total</td><td class="text-end fw-bold">{{ number_format($nfe->items->sum('quantity'), 0, ',', '.') }}</td><td class="text-end pe-3 fw-bold">R$ {{ number_format($nfe->items->sum('total'), 2, ',', '.') }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3">Dados do Recebimento</div>
            <div class="card-body">
                <form action="{{ route('receipts.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="nfe_invoice_id" value="{{ $nfe->id }}">

                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">Depósito *</label>
                        <select name="warehouse_id" class="form-select" required>
                        <option value="">-- Selecione --</option>
                        @foreach($warehouses as $w)<option value="{{ $w->id }}">{{ $w->name }} ({{ $w->city }}/{{ $w->state }})</option>@endforeach
                        </select></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Data Recebimento *</label><input type="date" name="receipt_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                    </div>

                    <h6 class="fw-bold text-muted mt-4 mb-3">Frete Empresa (opcional)</h6>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label fw-semibold">Valor Frete</label><input type="number" step="0.01" name="company_freight_total" class="form-control" value="0"></div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Transportadora</label>
                        <select name="company_freight_carrier_id" class="form-select">
                        <option value="">-- Nenhuma --</option>
                        @foreach($carriers as $c)<option value="{{ $c->id }}">{{ $c->display_name }}</option>@endforeach
                        </select></div>
                        <div class="col-md-4"><label class="form-label fw-semibold">CT-e</label><input type="text" name="company_freight_cte" class="form-control"></div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-12"><label class="form-label fw-semibold">Observações</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                    </div>

                    <div class="alert alert-info mt-3 mb-0" style="font-size:.85rem;">
                        <i class="bi bi-info-circle me-1"></i> Ao confirmar, serão criados <strong>{{ $nfe->items->count() }} lotes</strong> de estoque com custo unitário calculado automaticamente (preço + rateio de frete/seguro/outros).
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Confirmar Recebimento</button>
                        <a href="{{ route('nfe.show', $nfe) }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
