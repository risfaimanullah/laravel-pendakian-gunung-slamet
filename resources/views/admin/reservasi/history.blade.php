@extends('layouts.admin')
@section('title','Riwayat Pendakian')

@section('content')
<div class="card elevation-2">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-clock-rotate-left me-2"></i> Riwayat Pendakian (Selesai)</h3>
    </div>
    <div class="card-body">
        @php
            $statusMap = [
                'all' => 'Semua Status',
                0 => 'Diajukan',
                1 => 'Disetujui',
                2 => 'Sedang Mendaki',
                5 => 'Turun',
                3 => 'Selesai',
                4 => 'Ditolak',
                6 => 'Dibatalkan',
            ];
            $badgeMap = [
                0 => 'secondary',
                1 => 'primary',
                2 => 'info',
                5 => 'warning',
                3 => 'success',
                4 => 'danger',
                6 => 'dark',
            ];
        @endphp
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                            <th>Kode Pendakian</th>
                        <th>Ketua</th>
                        <th>Jumlah Anggota</th>
                        <th>Tgl Naik</th>
                        <th>Tgl Turun</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasis as $reservasi)
                        @php
                            $badge = $badgeMap[$reservasi->status] ?? 'secondary';
                            $label = $statusMap[$reservasi->status] ?? $reservasi->status;
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $reservasi->kode_reservasi }}</td>
                            <td>{{ $reservasi->pendaki->nama_lengkap ?? '-' }}</td>
                            <td>{{ $reservasi->jumlah_anggota ?? 0 }} org</td>
                            <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_naik)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_turun)->format('d M Y') }}</td>
                            <td><span class="badge bg-{{ $badge }}">{{ $label }}</span></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold">{{ $reservasi->metode_pembayaran ?? 'bayar di pos' }}</span>
                                    <small class="{{ $reservasi->bukti_pembayaran ? 'text-success' : 'text-muted' }}">
                                        {{ $reservasi->bukti_pembayaran ? 'Bukti ada' : 'Belum ada bukti' }}
                                    </small>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.reservasi.history.show', $reservasi) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Detail Riwayat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted">Belum ada Registrasi Pendakian selesai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $reservasis->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
