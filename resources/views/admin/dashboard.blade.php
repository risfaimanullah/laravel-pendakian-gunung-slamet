@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <p class="text-muted mb-4">Selamat datang, {{ auth()->user()->username }}</p>

    <style>
        .stat-card {
            background: var(--box-bg, #fff);
            color: #0f172a;
            border-radius: 12px;
            border: none;
        }
        .stat-card .inner h3 {
            font-weight: 600;
        }
        .stat-card .inner p {
            font-weight: 500;
        }
        .stat-card .icon {
            color: rgba(0, 0, 0, 0.15);
        }
    </style>

    <div class="row">
        @php
            $boxes = [
                ['label' => 'Total Pendaki', 'value' => $totalPendaki, 'icon' => 'users', 'bg' => '#64b5f6'],
                ['label' => 'Terverifikasi', 'value' => $totalPendakiVerified, 'icon' => 'user-check', 'bg' => '#81c784'],
                ['label' => 'Pendaftar', 'value' => $totalPendakiUnverified, 'icon' => 'user-clock', 'bg' => '#ffe082'],
                ['label' => 'Blacklist Pendaki', 'value' => $totalBlacklist, 'icon' => 'ban', 'bg' => '#e57373'],
                ['label' => 'Sedang Mendaki', 'value' => $pendakiSedangMendaki, 'icon' => 'hiking', 'bg' => '#4dd0e1'],
                ['label' => 'Pendakian Bulan Ini', 'value' => $reservasiBulanIni, 'icon' => 'calendar-alt', 'bg' => '#ba68c8'],
                ['label' => 'Total Pendakian', 'value' => $totalReservasi, 'icon' => 'list-alt', 'bg' => '#90caf9'],
                ['label' => 'Total Berita', 'value' => $totalBerita, 'icon' => 'newspaper', 'bg' => '#a5d6a7'],
            ];
        @endphp
        @foreach($boxes as $b)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="small-box stat-card" style="--box-bg: {{ $b['bg'] }};">
                <div class="inner">
                    <h3>{{ $b['value'] }}</h3>
                    <p class="mb-1">{{ $b['label'] }}</p>
                </div>
                <div class="icon">
                    <i class="fas fa-{{ $b['icon'] }}"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row">
        {{-- Grafik bulanan untuk semua tabel utama --}}
        <div class="col-lg-6 col-12">
            <div class="card card-outline card-primary mb-4 h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Perbandingan Bulanan ({{ now()->year }})</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartMonthly" height="140"></canvas>
                </div>
            </div>
        </div>

        {{-- Grafik total pendaki (jumlah anggota) pada Registrasi Pendakian selesai --}}
        <div class="col-lg-6 col-12">
            <div class="card card-outline card-success mb-4 h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Total Pendaki ({{ now()->year }})</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartTotalSelesai" height="140"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-info mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Perbandingan Tahunan ({{ $yearLabels[0] ?? now()->year }} - {{ $yearLabels[count($yearLabels)-1] ?? now()->addYears(4)->year }})</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartYearly" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    const bulanLabels = <?php echo json_encode($bulanLabels); ?>;
    const pendakiPerBulan = <?php echo json_encode($pendakiPerBulan); ?>;
    const reservasiPerBulan = <?php echo json_encode($reservasiPerBulan); ?>;
    const blacklistPerBulan = <?php echo json_encode($blacklistPerBulan); ?>;
    const yearLabels = <?php echo json_encode($yearLabels); ?>;
    const yearPendaki = <?php echo json_encode($yearPendaki); ?>;
    const yearReservasi = <?php echo json_encode($yearReservasi); ?>;
    const yearBerita = <?php echo json_encode($yearBerita); ?>;
    const yearBlacklist = <?php echo json_encode($yearBlacklist); ?>;
    const beritaPerBulan = <?php echo json_encode($beritaPerBulan); ?>;

    const monthlyCtx = document.getElementById('chartMonthly').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: bulanLabels,
            datasets: [
                {
                    label: 'Pendaki Terdaftar',
                    data: pendakiPerBulan,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Anggota pada Registrasi Pendakian Selesai',
                    data: reservasiPerBulan.map(v => Number(v) || 0),
                    backgroundColor: 'rgba(255, 205, 86, 0.7)',
                    borderColor: 'rgba(255, 205, 86, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Blacklist',
                    data: blacklistPerBulan,
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Berita',
                    data: beritaPerBulan,
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                },
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    const selesaiCtx = document.getElementById('chartTotalSelesai').getContext('2d');
    new Chart(selesaiCtx, {
        type: 'line',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Total Pendaki (Registrasi Pendakian Selesai)',
                data: reservasiPerBulan.map(v => Number(v) || 0),
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.15)',
                tension: 0.25,
                fill: true,
                borderWidth: 2,
                pointRadius: 3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    const yearlyCtx = document.getElementById('chartYearly').getContext('2d');
    new Chart(yearlyCtx, {
        type: 'bar',
        data: {
            labels: yearLabels,
            datasets: [
                {
                    label: 'Pendaki Terdaftar',
                    data: yearPendaki,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Registrasi Pendakian',
                    data: yearReservasi,
                    backgroundColor: 'rgba(255, 205, 86, 0.7)',
                    borderColor: 'rgba(255, 205, 86, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Berita',
                    data: yearBerita,
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Blacklist',
                    data: yearBlacklist,
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                },
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>
@endpush
