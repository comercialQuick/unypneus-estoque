@extends('layouts.app')
@section('title', 'Dashboard - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-grid-1x2-fill me-2"></i>Dashboard</h4>
    <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#EFF6FF;color:#2563EB;"><i class="bi bi-box-seam-fill"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Pneus em Estoque</div>
                    <div class="fw-bold fs-5">{{ number_format($totalStock, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#F0FDF4;color:#16A34A;"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Valor em Estoque</div>
                    <div class="fw-bold fs-5">R$ {{ number_format($totalValue, 2, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#FEF3C7;color:#D97706;"><i class="bi bi-file-earmark-text-fill"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">NF-e Pendentes</div>
                    <div class="fw-bold fs-5">{{ $pendingNfe }} <small class="text-muted fw-normal">/ {{ $totalNfe }}</small></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#FEF2F2;color:#DC2626;"><i class="bi bi-cart-check-fill"></i></div>
                <div>
                    <div class="text-muted" style="font-size:.75rem;">Total Vendas</div>
                    <div class="fw-bold fs-5">{{ $totalSales }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Estoque por Depósito --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header py-3">
                <i class="bi bi-house-door-fill me-1"></i> Estoque por Depósito
            </div>
            <div class="card-body p-0">
                @if($warehouses->count())
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th class="ps-3">Depósito</th><th class="text-end pe-3">Qtd.</th></tr></thead>
                        <tbody>
                        @foreach($warehouses as $w)
                            <tr>
                                <td class="ps-3">{{ $w->name }}<br><small class="text-muted">{{ $w->city }}/{{ $w->state }}</small></td>
                                <td class="text-end pe-3 fw-semibold">{{ number_format($w->total_qty ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhum depósito cadastrado</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Últimas Movimentações --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-arrow-left-right me-1"></i> Últimas Movimentações</span>
                <a href="{{ route('reports.movements') }}" class="btn btn-sm btn-outline-primary">Ver todas</a>
            </div>
            <div class="card-body p-0">
                @if($recentMovements->count())
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr><th class="ps-3">Data</th><th>Tipo</th><th>Depósito</th><th>Pneu</th><th class="text-end pe-3">Qtd.</th></tr>
                        </thead>
                        <tbody>
                        @foreach($recentMovements as $m)
                            <tr>
                                <td class="ps-3">{{ $m->movement_date->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($m->kind === 'IN')
                                        <span class="badge bg-success badge-status">Entrada</span>
                                    @elseif($m->kind === 'OUT')
                                        <span class="badge bg-danger badge-status">Saída</span>
                                    @elseif($m->kind === 'TRANSFER')
                                        <span class="badge bg-info badge-status">Transf.</span>
                                    @else
                                        <span class="badge bg-warning badge-status">Ajuste</span>
                                    @endif
                                </td>
                                <td>{{ $m->warehouse->name ?? '-' }}</td>
                                <td>{{ $m->tire->full_name ?? $m->reference ?? '-' }}</td>
                                <td class="text-end pe-3 fw-semibold">{{ number_format($m->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhuma movimentação registrada</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Últimas Vendas --}}
<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart-check-fill me-1"></i> Últimas Vendas</span>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary">Ver todas</a>
            </div>
            <div class="card-body p-0">
                @if($recentSales->count())
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr><th class="ps-3">#</th><th>Data</th><th>Cliente</th><th>Depósito</th><th>Entrega</th><th class="text-end pe-3">Total</th></tr>
                        </thead>
                        <tbody>
                        @foreach($recentSales as $s)
                            <tr>
                                <td class="ps-3"><a href="{{ route('sales.show', $s) }}">#{{ $s->id }}</a></td>
                                <td>{{ $s->sale_date->format('d/m/Y') }}</td>
                                <td>{{ $s->customer->name ?? '-' }}</td>
                                <td>{{ $s->warehouse->name ?? '-' }}</td>
                                <td>{{ $s->delivery_type_label }}</td>
                                <td class="text-end pe-3 fw-semibold">R$ {{ number_format($s->total, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhuma venda registrada</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
