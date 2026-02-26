<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UnyPneus® - Gestão de Estoque')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --uny-primary: #0A1F5C;
            --uny-secondary: #1A3A8F;
            --uny-accent: #2563EB;
            --uny-light: #EFF6FF;
            --uny-success: #16A34A;
            --uny-warning: #D97706;
            --uny-danger: #DC2626;
        }
        body { background: #f4f6fb; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        .sidebar {
            width: 260px; min-height: 100vh; background: var(--uny-primary);
            position: fixed; top: 0; left: 0; z-index: 1040;
            transition: transform .3s; overflow-y: auto;
        }
        .sidebar .brand { padding: 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar .brand h5 { color: #fff; margin: 0; font-weight: 700; font-size: 1.15rem; }
        .sidebar .brand small { color: rgba(255,255,255,.6); font-size: .75rem; }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75); padding: .65rem 1rem; border-radius: .5rem;
            margin: 2px 8px; font-size: .875rem; transition: all .15s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff; background: rgba(255,255,255,.12);
        }
        .sidebar .nav-link i { width: 24px; text-align: center; margin-right: .5rem; }
        .sidebar .nav-section { color: rgba(255,255,255,.4); font-size: .7rem; text-transform: uppercase;
            letter-spacing: .05em; padding: .75rem 1rem .25rem; margin-top: .5rem; }
        .main-content { margin-left: 260px; min-height: 100vh; }
        .top-bar {
            background: #fff; border-bottom: 1px solid #e5e7eb; padding: .75rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
        }
        .content-area { padding: 1.5rem; }
        .stat-card { border: none; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .stat-card .stat-icon {
            width: 48px; height: 48px; border-radius: .75rem;
            display: flex; align-items: center; justify-content: center; font-size: 1.25rem;
        }
        .table th { font-weight: 600; font-size: .8rem; text-transform: uppercase;
            letter-spacing: .03em; color: #6b7280; border-bottom-width: 1px; }
        .table td { vertical-align: middle; font-size: .875rem; }
        .badge-status { font-size: .75rem; padding: .35em .65em; }
        .btn-uny { background: var(--uny-primary); color: #fff; border: none; }
        .btn-uny:hover { background: var(--uny-secondary); color: #fff; }
        .page-header { margin-bottom: 1.5rem; }
        .page-header h4 { font-weight: 700; color: var(--uny-primary); margin: 0; }
        .card { border: none; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; font-weight: 600; }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <nav class="sidebar" id="sidebar">
        <div class="brand d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:var(--uny-accent);border-radius:.5rem;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-circle-fill text-white" style="font-size:.8rem;"></i>
            </div>
            <div>
                <h5>UnyPneus<sup style="font-size:.6rem;">®</sup></h5>
                <small>Gestão de Estoque</small>
            </div>
        </div>
        <div class="py-2">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <div class="nav-section">Operações</div>
            <a href="{{ route('stock.index') }}" class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Estoque
            </a>
            <a href="{{ route('nfe.index') }}" class="nav-link {{ request()->routeIs('nfe.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i> Notas Fiscais
            </a>
            <a href="{{ route('receipts.index') }}" class="nav-link {{ request()->routeIs('receipts.*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-down-left"></i> Recebimentos
            </a>
            <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <i class="bi bi-cart-check-fill"></i> Vendas
            </a>

            <div class="nav-section">Cadastros</div>
            <a href="{{ route('tires.index') }}" class="nav-link {{ request()->routeIs('tires.*') ? 'active' : '' }}">
                <i class="bi bi-vinyl-fill"></i> Pneus
            </a>
            <a href="{{ route('manufacturers.index') }}" class="nav-link {{ request()->routeIs('manufacturers.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Fabricantes
            </a>
            <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Fornecedores
            </a>
            <a href="{{ route('carriers.index') }}" class="nav-link {{ request()->routeIs('carriers.*') ? 'active' : '' }}">
                <i class="bi bi-truck-front-fill"></i> Transportadoras
            </a>
            <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Clientes
            </a>
            <a href="{{ route('warehouses.index') }}" class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i> Depósitos
            </a>

            <div class="nav-section">Relatórios</div>
            <a href="{{ route('reports.movements') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Movimentações
            </a>
        </div>
    </nav>

    {{-- Main Content --}}
    <div class="main-content">
        <div class="top-bar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <nav aria-label="breadcrumb" class="mb-0">
                    <ol class="breadcrumb mb-0" style="font-size:.85rem;">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted" style="font-size:.85rem;">
                    <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name ?? 'Usuário' }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Sair">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
