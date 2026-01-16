@extends('layouts.admin')

@section('title', 'Detail Registrasi Pendakian')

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
    $badge = $badgeMap[$reservasi->status] ?? 'secondary';
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card elevation-2 mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Detail Registrasi Pendakian</h3>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.reservasi.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                    <form action="{{ route('admin.reservasi.destroy', $reservasi) }}" method="POST" onsubmit="return confirm('Hapus data registrasi pendakian ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Kode Reservasi</dt><dd class="col-sm-8">{{ $reservasi->kode_reservasi }}</dd>
                    <dt class="col-sm-4">Ketua</dt><dd class="col-sm-8">{{ $reservasi->pendaki->nama_lengkap ?? '-' }}</dd>
                    <dt class="col-sm-4">Kontak</dt><dd class="col-sm-8">{{ $reservasi->no_telepon }}</dd>
                    <dt class="col-sm-4">Kontak Darurat</dt><dd class="col-sm-8">{{ $reservasi->no_telepon_darurat ?? '-' }}</dd>
                    <dt class="col-sm-4">Jenis Kegiatan</dt><dd class="col-sm-8">{{ $reservasi->jenis_kegiatan ?? '-' }}</dd>
                    <dt class="col-sm-4">Jumlah Anggota</dt><dd class="col-sm-8">{{ $reservasi->jumlah_anggota ?? 0 }} orang</dd>
                    <dt class="col-sm-4">Tanggal Naik</dt><dd class="col-sm-8">{{ \Carbon\Carbon::parse($reservasi->tanggal_naik)->format('d M Y') }}</dd>
                    <dt class="col-sm-4">Tanggal Turun</dt><dd class="col-sm-8">{{ \Carbon\Carbon::parse($reservasi->tanggal_turun)->format('d M Y') }}</dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><span class="badge bg-{{ $badge }}">{{ $statusMap[$reservasi->status] ?? $reservasi->status }}</span></dd>
                    @if((int) $reservasi->status === 4)
                        <dt class="col-sm-4">Alasan Ditolak</dt>
                        <dd class="col-sm-8">{{ $reservasi->alasan_penolakan ?? '-' }}</dd>
                    @endif
                    <dt class="col-sm-4">Metode Pembayaran</dt>
                    <dd class="col-sm-8">{{ $reservasi->metode_pembayaran ?? 'bayar di pos' }}</dd>
                    <dt class="col-sm-4">Bukti Pembayaran</dt>
                    <dd class="col-sm-8">
                        @if($reservasi->bukti_pembayaran)
                            <a href="{{ asset('storage/'.$reservasi->bukti_pembayaran) }}" target="_blank">Lihat bukti</a>
                        @else
                            <span class="text-muted">Belum ada</span>
                        @endif
                    </dd>
                    <dt class="col-sm-4">Laporan Pendakian</dt>
                    <dd class="col-sm-8">
                        @if($reservasi->laporan_mendaki)
                            <div class="small text-muted mb-1">Dikirim: {{ optional($reservasi->laporan_mendaki_at)->format('d M Y H:i') ?? '-' }}</div>
                            <div class="border rounded p-2 bg-light">{!! nl2br(e($reservasi->laporan_mendaki)) !!}</div>
                        @else
                            <span class="text-muted">Belum ada laporan dari pendaki.</span>
                        @endif
                    </dd>
                </dl>
                <hr>
                <h5 class="mb-2">Data Anggota</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:40px;">No</th>
                                <th>Nama</th>
                                <th style="width:100px;">Jenis Kelamin</th>
                                <th style="width:80px;">Usia</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>No HP Keluarga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservasi->anggota_data ?? [] as $idx => $anggota)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $anggota['nama'] ?? '-' }}</td>
                                    <td>{{ $anggota['jenis_kelamin'] ?? '-' }}</td>
                                    <td>{{ $anggota['usia'] ?? '-' }}</td>
                                    <td>{{ $anggota['alamat'] ?? '-' }}</td>
                                    <td>{{ $anggota['no_hp'] ?? '-' }}</td>
                                    <td>{{ $anggota['no_hp_keluarga'] ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">Tidak ada data anggota.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        @if((int)$reservasi->status !== 3)
            <div class="card elevation-2">
                <div class="card-header">
                    <h5 class="card-title mb-0">Ubah Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reservasi.update.status', $reservasi) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                @foreach($statusMap as $code => $label)
                                    <option value="{{ $code }}" {{ (int)$reservasi->status === (int)$code ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan (isi jika pilih Ditolak)</label>
                            <textarea name="alasan_penolakan" class="form-control" rows="3" maxlength="500">{{ old('alasan_penolakan', $reservasi->alasan_penolakan) }}</textarea>
                            <small class="text-muted">Wajib diisi jika status diubah menjadi Ditolak.</small>
                        </div>
                        <button class="btn btn-primary w-100" type="submit"><i class="fas fa-save me-1"></i> Simpan</button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info">Registrasi Pendakian sudah selesai dan tidak dapat diubah.</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectStatus = document.querySelector('select[name="status"]');
    const alasanField = document.querySelector('textarea[name="alasan_penolakan"]');
    const toggle = () => {
        if (!selectStatus || !alasanField) return;
        const need = selectStatus.value === '4';
        alasanField.required = need;
        alasanField.parentElement?.classList.toggle('d-none', false);
    };
    selectStatus?.addEventListener('change', toggle);
    toggle();
});
</script>
@endpush
