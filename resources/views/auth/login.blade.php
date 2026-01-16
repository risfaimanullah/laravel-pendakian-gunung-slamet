@extends('layouts.auth')
@section('content')
<style>
    :root {
        --bg-base: #f8fafc;
        --card-bg: #ffffff;
        --card-border: #e2e8f0;
        --accent: #22c55e;
        --muted: #6b7280;
    }
    body {
        min-height: 100vh;
        background: radial-gradient(circle at 20% 20%, rgba(34,197,94,0.08), transparent 28%),
                    radial-gradient(circle at 80% 10%, rgba(14,165,233,0.10), transparent 28%),
                    linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Inter', 'Roboto', sans-serif;
    }
    .auth-card {
        max-width: 460px;
        width: 100%;
        border-radius: 16px;
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        box-shadow: 0 12px 30px rgba(15,23,42,0.08);
        color: #0f172a;
    }
    .auth-header {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .auth-badge {
        width: 52px; height: 52px;
        border-radius: 12px;
        background: linear-gradient(135deg, #22c55e, #0ea5e9);
        display: inline-flex; align-items: center; justify-content: center;
        box-shadow: 0 10px 24px rgba(34,197,94,0.18);
        overflow: hidden;
    }
    .auth-title {
        font-weight: 700;
        margin: 0;
    }
    .auth-subtitle { color: var(--muted); margin: 2px 0 0; font-size: 14px; }
    label.form-label { font-weight: 600; color: #334155; }
    .form-control {
        border-radius: 12px;
        padding: 12px 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #0f172a;
    }
    .form-control:focus {
        border-color: rgba(34,197,94,0.6);
        box-shadow: 0 0 0 3px rgba(34,197,94,0.15);
    }
    .btn-primary {
        border-radius: 12px;
        padding: 12px;
        background: linear-gradient(135deg, #22c55e, #0ea5e9);
        border: none;
        font-weight: 700;
        color: #0b1220;
    }
    .btn-outline-secondary, .btn-outline-primary {
        border-radius: 12px;
        padding: 10px;
    }
    .link-muted {
        color: #0f172a;
        text-decoration: none;
        font-weight: 600;
    }
    .link-muted:hover { text-decoration: underline; }
</style>

<div class="container py-4">
    <div class="mx-auto auth-card p-4 p-md-5">
        <div class="auth-header mb-4">
            <div class="auth-badge">
                <img src="{{ asset('images/basecamp.png') }}" alt="Basecamp" style="width:100%; height:100%; object-fit: cover;">
            </div>
            <div>
                <h4 class="auth-title">Masuk</h4>
                <p class="auth-subtitle mb-0">Gunakan email atau username terdaftar</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="mb-3">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email atau Username</label>
                <input type="text" name="login" class="form-control" placeholder="email@contoh.com atau username" required autofocus value="{{ old('login') }}">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Kata Sandi</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-2">Masuk</button>
        </form>

        <div class="d-flex justify-content-between gap-2 mb-2">
            <a href="{{ route('password.request') }}" class="btn btn-outline-secondary w-50">Lupa Password</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary w-50">Daftar</a>
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('landing') }}" class="link-muted">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
