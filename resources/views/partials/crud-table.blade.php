{{-- Reusable CRUD table partial --}}
{{-- Variables: $title, $icon, $createRoute, $items, $headers, $routePrefix --}}
<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-{{ $icon }} me-2"></i>{{ $title }}</h4>
    <a href="{{ route($routePrefix . '.create') }}" class="btn btn-uny">
        <i class="bi bi-plus-lg me-1"></i> Novo
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        @foreach($headers as $h)
                            <th class="{{ $loop->first ? 'ps-3' : '' }} {{ $loop->last ? 'text-end pe-3' : '' }}">{{ $h }}</th>
                        @endforeach
                        <th class="text-end pe-3" style="width:120px;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        {{ $slot }}
                    @empty
                        <tr>
                            <td colspan="{{ count($headers) + 1 }}" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>Nenhum registro encontrado
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(method_exists($items, 'links'))
    <div class="mt-3">{{ $items->links() }}</div>
@endif
