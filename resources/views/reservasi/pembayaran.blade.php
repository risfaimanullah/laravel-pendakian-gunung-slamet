@extends('layouts.user')
@section('title', 'Pembayaran Registrasi Pendakian')

@section('content')
@include('partials.page-hero', ['title' => 'Pembayaran Registrasi Pendakian'])
@php
    $statusLabel = [0=>'Diajukan',1=>'Disetujui',2=>'Sedang Mendaki',5=>'Turun',3=>'Selesai',4=>'Ditolak',6=>'Dibatalkan'];
    $statusBadge = [0=>'secondary',1=>'success',2=>'info',5=>'warning',3=>'primary',4=>'danger',6=>'dark'];
    $bolehCetak = in_array((int) $reservasi->status, [1,2,3,5], true);
@endphp
<div class="container my-5">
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

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold mb-0">Form Pembayaran</h5>
                            <p class="text-muted small mb-0">Isi atau ubah metode pembayaran Anda.</p>
                        </div>
                        <a href="{{ route('reservasi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                    </div>
                    <form action="{{ route('reservasi.pembayaran.update', $reservasi) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="form-select" required>
                                <option value="bayar di pos" {{ old('metode_pembayaran', $reservasi->metode_pembayaran ?? 'bayar di pos') === 'bayar di pos' ? 'selected' : '' }}>Bayar di Pos</option>
                                <option value="transfer" {{ old('metode_pembayaran', $reservasi->metode_pembayaran) === 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                            <small class="text-muted">Pilih "Transfer" bila sudah melakukan pembayaran via transfer.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bukti Pembayaran (khusus transfer)</label>
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                            <small class="text-muted d-block">Unggah struk pembayaran untuk mempercepat verifikasi.</small>
                            @if($reservasi->bukti_pembayaran)
                                <div class="mt-2">
                                    <span class="text-muted small">Bukti saat ini:</span>
                                    <a class="d-block" target="_blank" href="{{ asset('storage/'.$reservasi->bukti_pembayaran) }}">Lihat bukti pembayaran</a>
                                </div>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Simpan Pembayaran</button>
                            <a href="{{ route('reservasi.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Status Registrasi Pendakian</p>
                            <span class="badge bg-{{ $statusBadge[$reservasi->status] ?? 'secondary' }}">{{ $statusLabel[$reservasi->status] ?? $reservasi->status }}</span>
                        </div>
                        @if(in_array((int) $reservasi->status, [1,2,3,5], true))
                            <a href="{{ route('reservasi.print', $reservasi) }}" class="btn btn-success btn-sm">
                                <i class="bi bi-printer-fill me-1"></i> Cetak Bukti
                            </a>
                        @endif
                    </div>
                    <hr>
                    <dl class="row mb-0 small">
                        <dt class="col-5">Nama Ketua</dt><dd class="col-7">{{ $reservasi->nama }}</dd>
                        <dt class="col-5">Jenis Kegiatan</dt><dd class="col-7">{{ $reservasi->jenis_kegiatan }}</dd>
                        <dt class="col-5">Jumlah Anggota</dt><dd class="col-7">{{ $reservasi->jumlah_anggota }} orang</dd>
                        <dt class="col-5">Tanggal Naik</dt><dd class="col-7">{{ \Carbon\Carbon::parse($reservasi->tanggal_naik)->format('d M Y') }}</dd>
                        <dt class="col-5">Tanggal Turun</dt><dd class="col-7">{{ \Carbon\Carbon::parse($reservasi->tanggal_turun)->format('d M Y') }}</dd>
                        <dt class="col-5">Metode Bayar</dt><dd class="col-7">{{ $reservasi->metode_pembayaran ?? 'bayar di pos' }}</dd>
                    </dl>
                    @unless($bolehCetak)
                        <div class="alert alert-warning mt-3 mb-0">
                            Cetak bukti Registrasi Pendakian tersedia setelah status disetujui.
                        </div>
                    @endunless
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const metodeSelect = document.getElementById('metode_pembayaran');
    const buktiInput = document.getElementById('bukti_pembayaran');

    function toggleRequirement() {
        if (!metodeSelect || !buktiInput) return;
        const isTransfer = metodeSelect.value === 'transfer';
        buktiInput.required = isTransfer;
    }

    metodeSelect?.addEventListener('change', toggleRequirement);
    toggleRequirement();
});
</script>
@endpush
@endsection
