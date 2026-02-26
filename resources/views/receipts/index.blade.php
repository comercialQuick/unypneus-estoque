@extends('layouts.app')
@section('title', 'Recebimentos - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Recebimentos</li>
@endsection
@section('content')
<div class="page-header"><h4><i class="bi bi-box-arrow-in-down-left me-2"></i>Recebimentos</h4></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-hover mb-0">
<thead><tr><th class="ps-3">#</th><th>NF-e</th><th>Fornecedor</th><th>Depósito</th><th>Data</th><th>Recebido por</th><th class="text-end pe-3">Ações</th></tr></thead>
<tbody>
@forelse($items as $item)
<tr>
<td class="ps-3 fw-semibold">{{ $item->id }}</td>
<td><a href="{{ route('nfe.show', $item->invoice) }}">#{{ $item->invoice->number ?? '-' }}</a></td>
<td>{{ $item->invoice->supplier->display_name ?? '-' }}</td>
<td>{{ $item->warehouse->name ?? '-' }}</td>
<td>{{ $item->receipt_date?->format('d/m/Y') ?? '-' }}</td>
<td>{{ $item->receivedBy->name ?? '-' }}</td>
<td class="text-end pe-3">
<a href="{{ route('receipts.show', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
<form action="{{ route('receipts.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir recebimento e lotes?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>
@empty
<tr><td colspan="7" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhum recebimento</td></tr>
@endforelse
</tbody></table></div></div></div>
@if($items->hasPages())<div class="mt-3">{{ $items->links() }}</div>@endif
@endsection
