<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UnyPneus® - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0A1F5C 0%, #1A3A8F 50%, #2563EB 100%); min-height: 100vh;
            display: flex; align-items: center; justify-content: center; }
        .login-card { max-width: 420px; width: 100%; border-radius: 1rem; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
    </style>
</head>
<body>
    <div class="login-card bg-white p-5">
        <div class="text-center mb-4">
            <div style="width:64px;height:64px;background:#0A1F5C;border-radius:1rem;display:inline-flex;align-items:center;justify-content:center;margin-bottom:.75rem;">
                <i class="bi bi-circle-fill text-white" style="font-size:1.5rem;"></i>
            </div>
            <h4 class="fw-bold" style="color:#0A1F5C;">UnyPneus<sup style="font-size:.5rem;">®</sup></h4>
            <p class="text-muted mb-0" style="font-size:.875rem;">Sistema de Gestão de Estoque</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger py-2" style="font-size:.85rem;">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
