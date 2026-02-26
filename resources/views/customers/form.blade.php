@extends('layouts.app')
@section('title', ($item->exists ? 'Editar' : 'Novo') . ' Cliente - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clientes</a></li>
    <li class="breadcrumb-item active">{{ $item->exists ? 'Editar' : 'Novo' }}</li>
@endsection
@section('content')
<div class="page-header"><h4><i class="bi bi-people-fill me-2"></i>{{ $item->exists ? 'Editar' : 'Novo' }} Cliente</h4></div>
<div class="card"><div class="card-body">
<form action="{{ $item->exists ? route('customers.update', $item) : route('customers.store') }}" method="POST">
@csrf @if($item->exists) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Nome *</label><input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required></div>
<div class="col-md-3"><label class="form-label fw-semibold">CNPJ/CPF</label><input type="text" name="cnpj_cpf" class="form-control" value="{{ old('cnpj_cpf', $item->cnpj_cpf) }}"></div>
<div class="col-md-3"><label class="form-label fw-semibold">Telefone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $item->phone) }}"></div>
<div class="col-md-4"><label class="form-label fw-semibold">E-mail</label><input type="email" name="email" class="form-control" value="{{ old('email', $item->email) }}"></div>
<div class="col-md-4"><label class="form-label fw-semibold">Endereço</label><input type="text" name="address" class="form-control" value="{{ old('address', $item->address) }}"></div>
<div class="col-md-3"><label class="form-label fw-semibold">Cidade</label><input type="text" name="city" class="form-control" value="{{ old('city', $item->city) }}"></div>
<div class="col-md-1"><label class="form-label fw-semibold">UF</label><input type="text" name="state" class="form-control" value="{{ old('state', $item->state) }}" maxlength="2"></div>
<div class="col-12"><label class="form-label fw-semibold">Observações</label><textarea name="notes" class="form-control" rows="3">{{ old('notes', $item->notes) }}</textarea></div>
</div>
<div class="mt-4 d-flex gap-2">
<button type="submit" class="btn btn-uny"><i class="bi bi-check-lg me-1"></i> Salvar</button>
<a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div></form></div></div>
@endsection
