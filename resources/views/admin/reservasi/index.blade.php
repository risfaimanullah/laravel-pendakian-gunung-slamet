@extends('layouts.admin')

@section('title', 'Manajemen Pendakian')

@section('content')
    @php
        $statusMap = [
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
    <div class="card elevation-2">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="card-title mb-0">Registrasi Masuk</h3>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                    <tr>
                            <th>Kode Pendakian</th>
                        <th>Ketua</th>
                            <th>Jumlah Anggota</th>
                            <th>Tanggal Naik</th>
                            <th>Tanggal Turun</th>
                            <th>Status</th>
                            <th>Alasan</th>
                            <th>Pembayaran</th>
                            <th>Laporan</th>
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
                                @if((int) $reservasi->status === 4 && $reservasi->alasan_penolakan)
                                    <small class="text-danger">{{ \Illuminate\Support\Str::limit($reservasi->alasan_penolakan, 80) }}</small>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold">{{ $reservasi->metode_pembayaran ?? 'bayar di pos' }}</span>
                                    <small class="{{ $reservasi->bukti_pembayaran ? 'text-success' : 'text-muted' }}">
                                        {{ $reservasi->bukti_pembayaran ? 'Bukti ada' : 'Belum ada bukti' }}
                                    </small>
                                </div>
                            </td>
                            <td>
                                @if($reservasi->laporan_mendaki)
                                    <div class="small">{{ \Illuminate\Support\Str::limit($reservasi->laporan_mendaki, 60) }}</div>
                                    <small class="text-muted">Update {{ optional($reservasi->laporan_mendaki_at)->format('d M Y H:i') ?? '-' }}</small>
                                @else
                                    <span class="text-muted small">Belum ada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.reservasi.show', $reservasi) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <form action="{{ route('admin.reservasi.destroy', $reservasi) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data registrasi pendakian ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $reservasis->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
