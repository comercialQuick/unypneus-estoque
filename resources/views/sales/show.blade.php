@extends('layouts.app')
@section('title', 'Venda #' . $sale->id . ' - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('sales.index') }}">Vendas</a></li>
    <li class="breadcrumb-item active">Venda #{{ $sale->id }}</li>
@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-cart-check-fill me-2"></i>Venda #{{ $sale->id }}</h4>
    <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Excluir venda e restaurar estoque?')">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Excluir</button>
    </form>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header py-3">Informações</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Cliente</td><td class="fw-semibold">{{ $sale->customer->name ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Depósito</td><td>{{ $sale->warehouse->name ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Data</td><td>{{ $sale->sale_date?->format('d/m/Y H:i') }}</td></tr>
                    <tr><td class="text-muted">Vendedor</td><td>{{ $sale->soldBy->name ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Entrega</td><td>{{ $sale->delivery_type_label }}</td></tr>
                    @if($sale->carrier)<tr><td class="text-muted">Transportadora</td><td>{{ $sale->carrier->display_name }}</td></tr>@endif
                    @if($sale->freight_total > 0)<tr><td class="text-muted">Frete</td><td>R$ {{ number_format($sale->freight_total, 2, ',', '.') }}</td></tr>@endif
                    @if($sale->pickup_by_name)<tr><td class="text-muted">Retirado por</td><td>{{ $sale->pickup_by_name }} {{ $sale->pickup_by_document ? '('.$sale->pickup_by_document.')' : '' }}</td></tr>@endif
                    @if($sale->notes)<tr><td class="text-muted">Obs.</td><td>{{ $sale->notes }}</td></tr>@endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3">Itens ({{ $sale->lines->count() }})</div>
            <div class="card-body p-0"><div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
            <thead><tr><th class="ps-3">Pneu</th><th>Lote</th><th class="text-end">Qtd</th><th class="text-end">Preço Unit.</th><th class="text-end pe-3">Subtotal</th></tr></thead>
            <tbody>
            @foreach($sale->lines as $line)
            <tr>
                <td class="ps-3 fw-semibold">{{ $line->lot->tire ? $line->lot->tire->full_name : 'N/A' }}</td>
                <td>#{{ $line->lot_id }}</td>
                <td class="text-end">{{ number_format($line->quantity, 0, ',', '.') }}</td>
                <td class="text-end">R$ {{ number_format($line->unit_sale_price, 2, ',', '.') }}</td>
                <td class="text-end pe-3 fw-semibold">R$ {{ number_format($line->subtotal, 2, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="border-top">
                <td colspan="2" class="ps-3 fw-bold">Total</td>
                <td class="text-end fw-bold">{{ number_format($sale->total_quantity, 0, ',', '.') }}</td>
                <td></td>
                <td class="text-end pe-3 fw-bold fs-5" style="color:#0A1F5C;">R$ {{ number_format($sale->total, 2, ',', '.') }}</td>
            </tr>
            </tbody></table></div></div>
        </div>
    </div>
</div>
@endsection
