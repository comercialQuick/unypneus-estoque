@extends('layouts.app')
@section('title', ($item->exists ? 'Editar' : 'Novo') . ' Fornecedor - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}">Fornecedores</a></li>
    <li class="breadcrumb-item active">{{ $item->exists ? 'Editar' : 'Novo' }}</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="bi bi-truck me-2"></i>{{ $item->exists ? 'Editar' : 'Novo' }} Fornecedor</h4></div>

<div class="card">
    <div class="card-body">
        <form action="{{ $item->exists ? route('suppliers.update', $item) : route('suppliers.store') }}" method="POST">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Razão Social *</label>
                    <input type="text" name="legal_name" class="form-control" value="{{ old('legal_name', $item->legal_name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nome Fantasia</label>
                    <input type="text" name="trade_name" class="form-control" value="{{ old('trade_name', $item->trade_name) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CNPJ</label>
                    <input type="text" name="cnpj" class="form-control" value="{{ old('cnpj', $item->cnpj) }}" maxlength="18">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">IE</label>
                    <input type="text" name="ie" class="form-control" value="{{ old('ie', $item->ie) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">País</label>
                    <input type="text" name="country" class="form-control" value="{{ old('country', $item->country ?? 'BR') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Endereço</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $item->address) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cidade</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $item->city) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">UF</label>
                    <input type="text" name="uf" class="form-control" value="{{ old('uf', $item->uf) }}" maxlength="2">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-uny"><i class="bi bi-check-lg me-1"></i> Salvar</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
