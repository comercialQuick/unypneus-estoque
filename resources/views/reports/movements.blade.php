@extends('layouts.app')
@section('title', 'Movimentações - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Movimentações</li>
@endsection
@section('content')
<div class="page-header"><h4><i class="bi bi-arrow-left-right me-2"></i>Relatório de Movimentações</h4></div>

{{-- Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#F0FDF4;color:#16A34A;"><i class="bi bi-box-arrow-in-down-left"></i></div>
                <div><div class="text-muted" style="font-size:.75rem;">Total Entradas</div><div class="fw-bold fs-5 text-success">{{ number_format($totalIn, 0, ',', '.') }}</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#FEF2F2;color:#DC2626;"><i class="bi bi-box-arrow-up-right"></i></div>
                <div><div class="text-muted" style="font-size:.75rem;">Total Saídas</div><div class="fw-bold fs-5 text-danger">{{ number_format($totalOut, 0, ',', '.') }}</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#EFF6FF;color:#2563EB;"><i class="bi bi-calculator"></i></div>
                <div><div class="text-muted" style="font-size:.75rem;">Saldo</div><div class="fw-bold fs-5">{{ number_format($totalIn - $totalOut, 0, ',', '.') }}</div></div>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem;">Tipo</label>
            <select name="kind" class="form-select form-select-sm">
            <option value="">Todos</option>
            <option value="IN" {{ request('kind') === 'IN' ? 'selected' : '' }}>Entrada</option>
            <option value="OUT" {{ request('kind') === 'OUT' ? 'selected' : '' }}>Saída</option>
            <option value="TRANSFER" {{ request('kind') === 'TRANSFER' ? 'selected' : '' }}>Transferência</option>
            <option value="ADJUSTMENT" {{ request('kind') === 'ADJUSTMENT' ? 'selected' : '' }}>Ajuste</option>
            </select></div>
            <div class="col-md-3"><label class="form-label fw-semibold" style="font-size:.8rem;">Depósito</label>
            <select name="warehouse_id" class="form-select form-select-sm">
            <option value="">Todos</option>
            @foreach($warehouses as $w)<option value="{{ $w->id }}" {{ request('warehouse_id') == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>@endforeach
            </select></div>
            <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem;">De</label><input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}"></div>
            <div class="col-md-2"><label class="form-label fw-semibold" style="font-size:.8rem;">Até</label><input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}"></div>
            <div class="col-md-1"><button type="submit" class="btn btn-sm btn-uny w-100"><i class="bi bi-search"></i></button></div>
            @if(request()->hasAny(['kind', 'warehouse_id', 'date_from', 'date_to']))
            <div class="col-md-1"><a href="{{ route('reports.movements') }}" class="btn btn-sm btn-outline-secondary w-100">Limpar</a></div>
            @endif
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-hover mb-0">
<thead><tr><th class="ps-3">Data</th><th>Tipo</th><th>Depósito</th><th>Pneu</th><th>Referência</th><th>Usuário</th><th class="text-end pe-3">Qtd</th></tr></thead>
<tbody>
@forelse($items as $item)
<tr>
<td class="ps-3">{{ $item->movement_date?->format('d/m/Y H:i') }}</td>
<td>
    @if($item->kind === 'IN')<span class="badge bg-success badge-status">Entrada</span>
    @elseif($item->kind === 'OUT')<span class="badge bg-danger badge-status">Saída</span>
    @elseif($item->kind === 'TRANSFER')<span class="badge bg-info badge-status">Transf.</span>
    @else<span class="badge bg-warning badge-status">Ajuste</span>@endif
</td>
<td>{{ $item->warehouse->name ?? '-' }}</td>
<td>{{ $item->tire ? $item->tire->full_name : '-' }}</td>
<td>{{ $item->reference ?: '-' }}</td>
<td>{{ $item->performedBy->name ?? '-' }}</td>
<td class="text-end pe-3 fw-semibold">{{ number_format($item->quantity, 0, ',', '.') }}</td>
</tr>
@empty
<tr><td colspan="7" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhuma movimentação</td></tr>
@endforelse
</tbody></table></div></div></div>
@if($items->hasPages())<div class="mt-3">{{ $items->links() }}</div>@endif
@endsection
