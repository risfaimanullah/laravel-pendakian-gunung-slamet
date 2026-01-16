@extends('layouts.user')
@section('title', 'Pendakian Terkini')
@section('content')
@include('partials.page-hero', ['title' => 'Pendakian Terkini'])
<div class="container mt-4 mb-5">
    <h2 class="mb-4">Pendakian Terkini</h2>

    @php
        $totalPendakiAktif = $totalPendakiAktif ?? ($sedangMendaki->sum('jumlah_anggota') ?? 0);
        $genderCounts = $genderCounts ?? ['Laki-laki' => 0, 'Perempuan' => 0];
    @endphp

    <style>
        .stat-card {
            background: #f7fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.08); }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: inline-flex; align-items: center; justify-content: center;
            color: #0f172a; background: #e2e8f0;
        }
        .weather-card {
            background: linear-gradient(135deg, #0d47a1 0%, #00b4d8 100%);
            border-radius: 16px;
            color: #fff;
            overflow: hidden;
        }
        .weather-blur {
            position: absolute; inset: 0;
            background: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.08), transparent 30%),
                        radial-gradient(circle at 80% 0%, rgba(255,255,255,0.12), transparent 30%);
            pointer-events: none;
        }
    </style>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-12">
            <div class="stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Pendaki Laki-laki</p>
                    <h3 class="fw-bold mb-0">{{ $genderCounts['Laki-laki'] ?? 0 }}</h3>
                </div>
                <span class="stat-icon"><i class="bi bi-gender-male"></i></span>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Pendaki Perempuan</p>
                    <h3 class="fw-bold mb-0">{{ $genderCounts['Perempuan'] ?? 0 }}</h3>
                </div>
                <span class="stat-icon"><i class="bi bi-gender-female"></i></span>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Sedang Mendaki</p>
                    <h3 class="fw-bold mb-0">{{ $totalPendakiAktif }}</h3>
                </div>
                <span class="stat-icon"><i class="bi bi-activity"></i></span>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Kuota Tersisa (Hari Ini)</p>
                    <h3 class="fw-bold mb-0">{{ $kuotaSisa ?? 0 }}</h3>
                </div>
                <span class="stat-icon"><i class="bi bi-clipboard-check"></i></span>
            </div>
        </div>
    </div>

    @if ($weatherData)
    <div class="weather-card position-relative shadow mb-4">
        <div class="weather-blur"></div>
        <div class="p-4 position-relative">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <div class="text-uppercase small fw-semibold mb-1">Cuaca Realtime</div>
                    <h4 class="fw-bold mb-0">Gunung Slamet</h4>
                </div>
                <div class="display-6 fw-bold">{{ $weatherData['temperature'] ?? '-' }}°C</div>
            </div>
            <div class="row mt-3">
                <div class="col-md-3 col-6 mb-2">
                    <div class="small text-white-50">Kecepatan Angin</div>
                    <div class="fw-semibold">{{ $weatherData['windspeed'] ?? '-' }} m/s</div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="small text-white-50">Arah Angin</div>
                    <div class="fw-semibold">{{ $weatherData['winddirection'] ?? '-' }}°</div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="small text-white-50">Kode Cuaca</div>
                    <div class="fw-semibold">{{ $weatherData['weathercode'] ?? '-' }}</div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="small text-white-50">Suhu</div>
                    <div class="fw-semibold">{{ $weatherData['temperature'] ?? '-' }}°C</div>
                </div>
            </div>
        </div>
    </div>
    @else
    <p class="text-center text-danger fw-bold mt-4">Data cuaca tidak tersedia saat ini.</p>
    @endif

    <div class="alert alert-info shadow-sm border-0">
        Angka di atas merupakan total pendaki aktif berdasarkan jumlah anggota di setiap Registrasi Pendakian berstatus <strong>Sedang Mendaki</strong>.
    </div>
</div>
@endsection
