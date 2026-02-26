@extends('layouts.guest')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold" style="font-size:.85rem;">E-mail</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" placeholder="seu@email.com" required autofocus>
        </div>
        @error('email')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
        <label class="form-label fw-semibold" style="font-size:.85rem;">Senha</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="••••••••" required>
        </div>
        @error('password')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" name="remember" id="remember">
        <label class="form-check-label" for="remember" style="font-size:.85rem;">Lembrar-me</label>
    </div>
    <button type="submit" class="btn w-100 py-2 fw-semibold" style="background:#0A1F5C;color:#fff;">
        <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
    </button>
</form>
<div class="text-center mt-3">
    <small class="text-muted">Credenciais padrão: admin@unypneus.com.br / admin123</small>
</div>
@endsection
