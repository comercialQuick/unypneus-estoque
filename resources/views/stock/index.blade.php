@extends('layouts.app')
@section('title', 'Estoque - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Estoque</li>
@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-box-seam-fill me-2"></i>Estoque de Pneus</h4>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
@foreach($summary as $s)
<div class="col-md-3 col-sm-6">
    <div class="card stat-card p-3">
        <div class="d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:#EFF6FF;color:#2563EB;"><i class="bi bi-house-door-fill"></i></div>
            <div>
                <div class="text-muted" style="font-size:.75rem;">{{ $s->warehouse->name ?? 'Sem depósito' }}</div>
                <div class="fw-bold">{{ number_format($s->total_qty, 0, ',', '.') }} un.</div>
                <div class="text-muted" style="font-size:.75rem;">R$ {{ number_format($s->total_value, 2, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>
@endforeach
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:.8rem;">Depósito</label>
                <select name="warehouse_id" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach($warehouses as $w)<option value="{{ $w->id }}" {{ request('warehouse_id') == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.8rem;">Buscar pneu</label>
                <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Marca ou modelo...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-uny w-100"><i class="bi bi-search me-1"></i>Filtrar</button>
            </div>
            @if(request()->hasAny(['warehouse_id', 'search']))
            <div class="col-md-2">
                <a href="{{ route('stock.index') }}" class="btn btn-sm btn-outline-secondary w-100">Limpar</a>
            </div>
            @endif
        </form>
    </div>
</div>

{{-- Stock Table --}}
<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-hover mb-0">
<thead><tr><th class="ps-3">Lote</th><th>Pneu</th><th>Depósito</th><th>Fornecedor</th><th class="text-end">Custo Unit.</th><th class="text-end">Qtd Disp.</th><th class="text-end pe-3">Preço Sug.</th></tr></thead>
<tbody>
@forelse($items as $item)
<tr>
<td class="ps-3">#{{ $item->id }}</td>
<td class="fw-semibold">{{ $item->tire ? $item->tire->full_name : 'N/A' }}</td>
<td>{{ $item->warehouse->name ?? '-' }}</td>
<td>{{ $item->supplier->display_name ?? '-' }}</td>
<td class="text-end">R$ {{ number_format($item->unit_cost_gross, 2, ',', '.') }}</td>
<td class="text-end fw-semibold">{{ number_format($item->quantity_available, 0, ',', '.') }}</td>
<td class="text-end pe-3 text-success fw-semibold">R$ {{ number_format($item->suggested_price, 2, ',', '.') }}</td>
</tr>
@empty
<tr><td colspan="7" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhum pneu em estoque</td></tr>
@endforelse
</tbody></table></div></div></div>
@if($items->hasPages())<div class="mt-3">{{ $items->links() }}</div>@endif
@endsection
