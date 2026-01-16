@extends('layouts.auth')
@section('content')
<div class="d-flex align-items-center justify-content-center py-5">
    <div class="card shadow-sm border-0" style="max-width: 420px; width: 100%; border-radius: 16px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="auth-icon mb-3"><i class="bi bi-shield-lock"></i></div>
                <h4 class="fw-bold mb-1">Reset Password</h4>
                <p class="text-muted mb-0">Masukkan email terdaftar dan password baru.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="mb-3">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Terdaftar</label>
                    <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="********" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="********" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </form>

            <div class="d-flex justify-content-between gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-secondary w-50">Kembali ke Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary w-50">Daftar</a>
            </div>
        </div>
    </div>
</div>
@endsection
