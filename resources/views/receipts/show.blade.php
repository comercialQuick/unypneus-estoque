@extends('layouts.app')
@section('title', 'Recebimento #' . $receipt->id . ' - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('receipts.index') }}">Recebimentos</a></li>
    <li class="breadcrumb-item active">#{{ $receipt->id }}</li>
@endsection
@section('content')
<div class="page-header"><h4><i class="bi bi-box-arrow-in-down-left me-2"></i>Recebimento #{{ $receipt->id }}</h4></div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header py-3">Informações</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">NF-e</td><td class="fw-semibold"><a href="{{ route('nfe.show', $receipt->invoice) }}">#{{ $receipt->invoice->number }}</a></td></tr>
                    <tr><td class="text-muted">Fornecedor</td><td>{{ $receipt->invoice->supplier->display_name ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Depósito</td><td class="fw-semibold">{{ $receipt->warehouse->name ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Data</td><td>{{ $receipt->receipt_date?->format('d/m/Y') }}</td></tr>
                    <tr><td class="text-muted">Recebido por</td><td>{{ $receipt->receivedBy->name ?? '-' }}</td></tr>
                    @if($receipt->company_freight_total > 0)
                    <tr><td class="text-muted">Frete Empresa</td><td>R$ {{ number_format($receipt->company_freight_total, 2, ',', '.') }}</td></tr>
                    @endif
                    @if($receipt->notes)<tr><td class="text-muted">Obs.</td><td>{{ $receipt->notes }}</td></tr>@endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3">Lotes Criados ({{ $receipt->stockLots->count() }})</div>
            <div class="card-body p-0"><div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
            <thead><tr><th class="ps-3">Pneu</th><th class="text-end">Qtd Receb.</th><th class="text-end">Qtd Disp.</th><th class="text-end">Custo Unit.</th><th class="text-end pe-3">Sugerido</th></tr></thead>
            <tbody>
            @foreach($receipt->stockLots as $lot)
            <tr>
                <td class="ps-3">{{ $lot->tire ? $lot->tire->full_name : 'Lote #'.$lot->id }}</td>
                <td class="text-end">{{ number_format($lot->quantity_received, 0, ',', '.') }}</td>
                <td class="text-end fw-semibold">{{ number_format($lot->quantity_available, 0, ',', '.') }}</td>
                <td class="text-end">R$ {{ number_format($lot->unit_cost_gross, 2, ',', '.') }}</td>
                <td class="text-end pe-3 text-success fw-semibold">R$ {{ number_format($lot->suggested_price, 2, ',', '.') }}</td>
            </tr>
            @endforeach
            </tbody></table></div></div>
        </div>
    </div>
</div>
@endsection
