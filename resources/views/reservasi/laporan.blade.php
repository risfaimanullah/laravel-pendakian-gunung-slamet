@extends('layouts.user')
@section('title', 'Laporan Pendakian')

@section('content')
@include('partials.page-hero', ['title' => 'Laporan Pendakian'])
@php
    $statusLabel = [0=>'Diajukan',1=>'Disetujui',2=>'Sedang Mendaki',5=>'Turun',3=>'Selesai',4=>'Ditolak',6=>'Dibatalkan'];
    $statusBadge = [0=>'secondary',1=>'success',2=>'info',5=>'warning',3=>'primary',4=>'danger',6=>'dark'];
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
                            <h5 class="fw-bold mb-0">Laporkan Kondisi Pendakian</h5>
                            <p class="text-muted small mb-0">Isi catatan singkat agar admin dapat memantau rombongan.</p>
                        </div>
                        <a href="{{ route('reservasi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                    </div>
                    <form action="{{ route('reservasi.laporan.update', $reservasi) }}" method="POST" class="mt-3">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Catatan Terkini</label>
                            <textarea name="catatan" class="form-control" rows="5" minlength="10" maxlength="500" required placeholder="Contoh: Rombongan tiba di Pos 3, cuaca cerah.">{{ old('catatan', $reservasi->laporan_mendaki) }}</textarea>
                            <small class="text-muted">Berikan update singkat (maks 500 karakter). Fitur tersedia saat status <strong>Sedang Mendaki</strong> atau <strong>Turun</strong>.</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Simpan Laporan</button>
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
                    </div>
                    <hr>
                    <dl class="row mb-0 small">
                        <dt class="col-5">Kode Reservasi</dt><dd class="col-7">{{ $reservasi->kode_reservasi }}</dd>
                        <dt class="col-5">Tanggal Naik</dt><dd class="col-7">{{ \Carbon\Carbon::parse($reservasi->tanggal_naik)->format('d M Y') }}</dd>
                        <dt class="col-5">Tanggal Turun</dt><dd class="col-7">{{ \Carbon\Carbon::parse($reservasi->tanggal_turun)->format('d M Y') }}</dd>
                        <dt class="col-5">Jumlah Anggota</dt><dd class="col-7">{{ $reservasi->jumlah_anggota }} orang</dd>
                    </dl>
                    <div class="mt-3">
                        <p class="text-muted mb-1">Laporan Terakhir</p>
                        @if($reservasi->laporan_mendaki)
                            <div class="border rounded p-2 bg-light">
                                <div class="small text-muted mb-1">Dikirim {{ optional($reservasi->laporan_mendaki_at)->format('d M Y H:i') ?? '-' }}</div>
                                <div class="small mb-0">{!! nl2br(e($reservasi->laporan_mendaki)) !!}</div>
                            </div>
                        @else
                            <span class="text-muted small">Belum ada laporan yang dikirim.</span>
                        @endif
                    </div>
                    @if(in_array((int) $reservasi->status, [2,5], true))
                        <div class="mt-4">
                            <p class="text-muted mb-2">Tandai Status</p>
                            <form action="{{ route('reservasi.status', $reservasi) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="aksi" value="turun">
                                <button type="submit" class="btn btn-outline-secondary w-100" onclick="return confirm('Yakin menandai rombongan sudah turun?')">Sudah Turun</button>
                            </form>
                            <form action="{{ route('reservasi.status', $reservasi) }}" method="POST" class="d-flex gap-2 mt-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="aksi" value="selesai">
                                <button type="submit" class="btn btn-success w-100" onclick="return confirm('Tutup pendakian ini sebagai selesai?')">Tandai Selesai</button>
                            </form>
                        </div>
                    @else
                        <div class="alert alert-info mt-3 mb-0">
                            Perubahan status hanya bisa dilakukan saat pendakian sedang berlangsung.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
