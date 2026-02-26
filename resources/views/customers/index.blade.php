@extends('layouts.app')
@section('title', 'Clientes - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Clientes</li>
@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-people-fill me-2"></i>Clientes</h4>
    <a href="{{ route('customers.create') }}" class="btn btn-uny"><i class="bi bi-plus-lg me-1"></i> Novo Cliente</a>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table table-hover mb-0">
<thead><tr><th class="ps-3">Nome</th><th>CNPJ/CPF</th><th>Telefone</th><th>Cidade/UF</th><th class="text-end pe-3">Ações</th></tr></thead>
<tbody>
@forelse($items as $item)
<tr>
<td class="ps-3 fw-semibold">{{ $item->name }}</td>
<td>{{ $item->cnpj_cpf ?: '-' }}</td>
<td>{{ $item->phone ?: '-' }}</td>
<td>{{ $item->city }}{{ $item->state ? '/'.$item->state : '' }}</td>
<td class="text-end pe-3">
<a href="{{ route('customers.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
<form action="{{ route('customers.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
</td></tr>
@empty
<tr><td colspan="5" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhum cliente</td></tr>
@endforelse
</tbody></table></div></div></div>
@if($items->hasPages())<div class="mt-3">{{ $items->links() }}</div>@endif
@endsection
