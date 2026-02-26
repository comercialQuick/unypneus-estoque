@extends('layouts.app')
@section('title', ($item->exists ? 'Editar' : 'Novo') . ' Fabricante - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('manufacturers.index') }}">Fabricantes</a></li>
    <li class="breadcrumb-item active">{{ $item->exists ? 'Editar' : 'Novo' }}</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="bi bi-building me-2"></i>{{ $item->exists ? 'Editar' : 'Novo' }} Fabricante</h4></div>

<div class="card">
    <div class="card-body">
        <form action="{{ $item->exists ? route('manufacturers.update', $item) : route('manufacturers.store') }}" method="POST">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nome *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">País</label>
                    <input type="text" name="country" class="form-control" value="{{ old('country', $item->country ?? 'Brasil') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Estado</label>
                    <input type="text" name="state" class="form-control" value="{{ old('state', $item->state) }}" maxlength="100">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_imported" value="1" class="form-check-input" id="is_imported"
                            {{ old('is_imported', $item->is_imported) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_imported">Fabricante importado</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-uny"><i class="bi bi-check-lg me-1"></i> Salvar</button>
                <a href="{{ route('manufacturers.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
