@extends('layouts.app')
@section('title', 'Fornecedores - UnyPneus®')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Fornecedores</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-truck me-2"></i>Fornecedores</h4>
    <a href="{{ route('suppliers.create') }}" class="btn btn-uny"><i class="bi bi-plus-lg me-1"></i> Novo Fornecedor</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th class="ps-3">Razão Social</th><th>Nome Fantasia</th><th>CNPJ</th><th>Cidade/UF</th><th class="text-end pe-3">Ações</th></tr>
                </thead>
                <tbody>
                @forelse($items as $item)
                    <tr>
                        <td class="ps-3 fw-semibold">{{ $item->legal_name }}</td>
                        <td>{{ $item->trade_name ?: '-' }}</td>
                        <td>{{ $item->cnpj ?: '-' }}</td>
                        <td>{{ $item->city }}{{ $item->uf ? '/'.$item->uf : '' }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('suppliers.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('suppliers.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhum fornecedor cadastrado</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@if($items->hasPages())<div class="mt-3">{{ $items->links() }}</div>@endif
@endsection
