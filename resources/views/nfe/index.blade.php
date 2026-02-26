@extends('layouts.app')
@section('title', 'Notas Fiscais - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Notas Fiscais</li>
@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-file-earmark-text-fill me-2"></i>Notas Fiscais (NF-e)</h4>
    <div class="d-flex gap-2">
        <div class="btn-group btn-group-sm">
            <a href="{{ route('nfe.index') }}" class="btn {{ !request('status') ? 'btn-uny' : 'btn-outline-secondary' }}">Todas</a>
            <a href="{{ route('nfe.index', ['status' => 'pending']) }}" class="btn {{ request('status') === 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">Pendentes</a>
            <a href="{{ route('nfe.index', ['status' => 'received']) }}" class="btn {{ request('status') === 'received' ? 'btn-success' : 'btn-outline-secondary' }}">Recebidas</a>
        </div>
        <a href="{{ route('nfe.create') }}" class="btn btn-uny"><i class="bi bi-plus-lg me-1"></i> Nova NF-e</a>
    </div>
</div>

<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-hover mb-0">
<thead><tr><th class="ps-3">Número</th><th>Fornecedor</th><th>Data Emissão</th><th>Valor NF</th><th>Status</th><th class="text-end pe-3">Ações</th></tr></thead>
<tbody>
@forelse($items as $item)
<tr>
<td class="ps-3 fw-semibold">{{ $item->number }}</td>
<td>{{ $item->supplier->display_name ?? '-' }}</td>
<td>{{ $item->issue_datetime ? $item->issue_datetime->format('d/m/Y') : '-' }}</td>
<td>R$ {{ number_format($item->v_nf ?? 0, 2, ',', '.') }}</td>
<td>
    @if($item->is_received)
        <span class="badge bg-success badge-status">Recebida</span>
    @else
        <span class="badge bg-warning text-dark badge-status">Pendente</span>
    @endif
</td>
<td class="text-end pe-3">
<a href="{{ route('nfe.show', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
<a href="{{ route('nfe.edit', $item) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('nfe.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir NF-e e todos os itens?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>
@empty
<tr><td colspan="6" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhuma NF-e cadastrada</td></tr>
@endforelse
</tbody></table></div></div></div>
@if($items->hasPages())<div class="mt-3">{{ $items->links() }}</div>@endif
@endsection
