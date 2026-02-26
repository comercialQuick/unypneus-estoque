@extends('layouts.app')
@section('title', ($item->exists ? 'Editar' : 'Novo') . ' Pneu - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('tires.index') }}">Pneus</a></li>
    <li class="breadcrumb-item active">{{ $item->exists ? 'Editar' : 'Novo' }}</li>
@endsection

@section('content')
<div class="page-header"><h4><i class="bi bi-vinyl-fill me-2"></i>{{ $item->exists ? 'Editar' : 'Novo' }} Pneu</h4></div>

<div class="card">
    <div class="card-body">
        <form action="{{ $item->exists ? route('tires.update', $item) : route('tires.store') }}" method="POST">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Marca *</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand', $item->brand) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Modelo *</label>
                    <input type="text" name="model" class="form-control" value="{{ old('model', $item->model) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Fabricante</label>
                    <select name="manufacturer_id" class="form-select">
                        <option value="">-- Selecione --</option>
                        @foreach($manufacturers as $m)
                            <option value="{{ $m->id }}" {{ old('manufacturer_id', $item->manufacturer_id) == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Largura (mm)</label>
                    <input type="number" name="width_mm" class="form-control" value="{{ old('width_mm', $item->width_mm) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Perfil (%)</label>
                    <input type="number" name="aspect_ratio" class="form-control" value="{{ old('aspect_ratio', $item->aspect_ratio) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Aro (pol.)</label>
                    <input type="text" name="rim_inch" class="form-control" value="{{ old('rim_inch', $item->rim_inch) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Lonas</label>
                    <input type="text" name="ply_rating" class="form-control" value="{{ old('ply_rating', $item->ply_rating) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Índ. Carga</label>
                    <input type="text" name="load_index" class="form-control" value="{{ old('load_index', $item->load_index) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Índ. Veloc.</label>
                    <input type="text" name="speed_index" class="form-control" value="{{ old('speed_index', $item->speed_index) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tipo de Banda</label>
                    <input type="text" name="tread_type" class="form-control" value="{{ old('tread_type', $item->tread_type) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Segmento</label>
                    <input type="text" name="segment" class="form-control" value="{{ old('segment', $item->segment) }}" placeholder="Carga, Passeio, SUV...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">EAN</label>
                    <input type="text" name="ean" class="form-control" value="{{ old('ean', $item->ean) }}" maxlength="14">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-uny"><i class="bi bi-check-lg me-1"></i> Salvar</button>
                <a href="{{ route('tires.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
