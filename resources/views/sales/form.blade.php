@extends('layouts.app')
@section('title', 'Nova Venda - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('sales.index') }}">Vendas</a></li>
    <li class="breadcrumb-item active">Nova Venda</li>
@endsection
@section('content')
<div class="page-header"><h4><i class="bi bi-cart-check-fill me-2"></i>Nova Venda</h4></div>

<form action="{{ route('sales.store') }}" method="POST" id="saleForm">
@csrf

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header py-3">Dados da Venda</div>
            <div class="card-body">
                <div class="mb-3"><label class="form-label fw-semibold">Cliente *</label>
                <select name="customer_id" class="form-select" required>
                <option value="">-- Selecione --</option>
                @foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select></div>

                <div class="mb-3"><label class="form-label fw-semibold">Depósito *</label>
                <select name="warehouse_id" class="form-select" required id="warehouseSelect">
                <option value="">-- Selecione --</option>
                @foreach($warehouses as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach
                </select></div>

                <div class="mb-3"><label class="form-label fw-semibold">Data *</label>
                <input type="date" name="sale_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>

                <div class="mb-3"><label class="form-label fw-semibold">Tipo Entrega *</label>
                <select name="delivery_type" class="form-select" required>
                <option value="PICKUP">Retirada</option>
                <option value="UNY_DELIVERY">Entrega UnyPneus</option>
                <option value="CARRIER_DELIVERY">Transportadora</option>
                </select></div>

                <div class="mb-3"><label class="form-label fw-semibold">Transportadora</label>
                <select name="carrier_id" class="form-select">
                <option value="">-- Nenhuma --</option>
                @foreach($carriers as $c)<option value="{{ $c->id }}">{{ $c->display_name }}</option>@endforeach
                </select></div>

                <div class="mb-3"><label class="form-label fw-semibold">Frete (R$)</label>
                <input type="number" step="0.01" name="freight_total" class="form-control" value="0"></div>

                <div class="mb-3"><label class="form-label fw-semibold">Retirado por</label>
                <input type="text" name="pickup_by_name" class="form-control" placeholder="Nome"></div>

                <div class="mb-3"><label class="form-label fw-semibold">Doc. Retirada</label>
                <input type="text" name="pickup_by_document" class="form-control" placeholder="CPF/RG"></div>

                <div class="mb-3"><label class="form-label fw-semibold">Observações</label>
                <textarea name="notes" class="form-control" rows="2"></textarea></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-ul me-1"></i> Itens da Venda</span>
                <button type="button" class="btn btn-sm btn-uny" onclick="addLine()"><i class="bi bi-plus-lg me-1"></i>Adicionar Linha</button>
            </div>
            <div class="card-body" id="linesContainer">
                <div class="text-center text-muted py-3" id="emptyMsg">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>Clique em "Adicionar Linha" para incluir pneus
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-bold">Total: </span>
                    <span class="fw-bold fs-5" style="color:#0A1F5C;" id="grandTotal">R$ 0,00</span>
                </div>
                <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Confirmar Venda</button>
            </div>
        </div>
    </div>
</div>
</form>

@push('scripts')
<script>
const lots = @json($lots);
let lineCount = 0;

function addLine() {
    document.getElementById('emptyMsg')?.remove();
    const idx = lineCount++;
    const warehouseId = document.getElementById('warehouseSelect').value;
    const filteredLots = warehouseId ? lots.filter(l => l.warehouse_id == warehouseId) : lots;

    let options = '<option value="">-- Selecione lote --</option>';
    filteredLots.forEach(l => {
        const tireName = l.tire ? `${l.tire.brand} ${l.tire.model}` : `Lote #${l.id}`;
        const whName = l.warehouse ? l.warehouse.name : '';
        options += `<option value="${l.id}" data-price="${l.unit_cost_gross}" data-avail="${l.quantity_available}">${tireName} | ${whName} | Disp: ${Math.floor(l.quantity_available)} | Custo: R$ ${parseFloat(l.unit_cost_gross).toFixed(2)}</option>`;
    });

    const html = `
    <div class="row g-2 mb-2 align-items-end line-row" id="line-${idx}">
        <div class="col-md-5">
            <label class="form-label fw-semibold" style="font-size:.8rem;">Lote *</label>
            <select name="lines[${idx}][lot_id]" class="form-select form-select-sm" required onchange="updateLinePrice(${idx}, this)">${options}</select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold" style="font-size:.8rem;">Qtd *</label>
            <input type="number" name="lines[${idx}][quantity]" class="form-control form-control-sm" min="1" required oninput="calcTotal()">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold" style="font-size:.8rem;">Preço Unit. *</label>
            <input type="number" step="0.01" name="lines[${idx}][unit_sale_price]" class="form-control form-control-sm" min="0" required oninput="calcTotal()" id="price-${idx}">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeLine(${idx})"><i class="bi bi-trash"></i></button>
        </div>
    </div>`;
    document.getElementById('linesContainer').insertAdjacentHTML('beforeend', html);
}

function updateLinePrice(idx, sel) {
    const opt = sel.options[sel.selectedIndex];
    const cost = parseFloat(opt.dataset.price || 0);
    const suggested = (cost * 1.3).toFixed(2);
    document.getElementById('price-' + idx).value = suggested;
    calcTotal();
}

function removeLine(idx) {
    document.getElementById('line-' + idx)?.remove();
    calcTotal();
}

function calcTotal() {
    let total = 0;
    document.querySelectorAll('.line-row').forEach(row => {
        const qty = parseFloat(row.querySelector('[name*="quantity"]')?.value || 0);
        const price = parseFloat(row.querySelector('[name*="unit_sale_price"]')?.value || 0);
        total += qty * price;
    });
    document.getElementById('grandTotal').textContent = 'R$ ' + total.toFixed(2).replace('.', ',');
}
</script>
@endpush
@endsection
