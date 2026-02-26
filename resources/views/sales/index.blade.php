@extends('layouts.app')
@section('title', 'Vendas - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Vendas</li>
@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-cart-check-fill me-2"></i>Vendas</h4>
    <a href="{{ route('sales.create') }}" class="btn btn-uny"><i class="bi bi-plus-lg me-1"></i> Nova Venda</a>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-hover mb-0">
<thead><tr><th class="ps-3">#</th><th>Data</th><th>Cliente</th><th>Depósito</th><th>Entrega</th><th class="text-end">Qtd</th><th class="text-end pe-3">Total</th><th class="text-end pe-3">Ações</th></tr></thead>
<tbody>
@forelse($items as $item)
<tr>
<td class="ps-3 fw-semibold">{{ $item->id }}</td>
<td>{{ $item->sale_date?->format('d/m/Y') }}</td>
<td>{{ $item->customer->name ?? '-' }}</td>
<td>{{ $item->warehouse->name ?? '-' }}</td>
<td>{{ $item->delivery_type_label }}</td>
<td class="text-end">{{ number_format($item->total_quantity, 0, ',', '.') }}</td>
<td class="text-end pe-3 fw-semibold">R$ {{ number_format($item->total, 2, ',', '.') }}</td>
<td class="text-end pe-3">
<a href="{{ route('sales.show', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
<form action="{{ route('sales.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir venda e restaurar estoque?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>
@empty
<tr><td colspan="8" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhuma venda</td></tr>
@endforelse
</tbody></table></div></div></div>
@if($items->hasPages())<div class="mt-3">{{ $items->links() }}</div>@endif
@endsection
