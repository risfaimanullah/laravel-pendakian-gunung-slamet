@extends('layouts.user')
@section('title', 'Registrasi Pendakian')

@section('content')
@include('partials.page-hero', ['title' => 'Form Registrasi Pendakian'])

<div class="container my-5">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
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

    @php $pendaki = Auth::user()->pendaki; @endphp
    <script type="application/json" id="old-anggota-json">@json(old('anggota', []))</script>

    <div class="alert alert-info border-0 shadow-sm">Pastikan data diisi dengan benar.</div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('reservasi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Ketua</label>
                                <input type="text" name="nama" class="form-control" value="{{ old('nama', $pendaki->nama_lengkap ?? '') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Usia</label>
                                <input type="number" name="usia" class="form-control" value="{{ old('usia', $pendaki->usia ?? '') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Jumlah Anggota</label>
                                <input type="number" name="jumlah_anggota" id="jumlah_anggota" class="form-control" value="{{ old('jumlah_anggota', 1) }}" min="1" required>
                                <small class="text-muted">Isi total orang (ketua + anggota lain).</small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Jenis Kegiatan</label>
                                <select name="jenis_kegiatan" class="form-select" required>
                                    <option value="Tektok" {{ old('jenis_kegiatan') === 'Tektok' ? 'selected' : '' }}>Tektok</option>
                                    <option value="Camp" {{ old('jenis_kegiatan') === 'Camp' ? 'selected' : '' }}>Camp</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No Telepon</label>
                                <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $pendaki->no_telepon ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No Telepon Darurat</label>
                                <input type="text" name="no_telepon_darurat" class="form-control" value="{{ old('no_telepon_darurat') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $pendaki->alamat ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Naik</label>
                                <input type="date" name="tanggal_naik" class="form-control" value="{{ old('tanggal_naik') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Turun</label>
                                <input type="date" name="tanggal_turun" class="form-control" value="{{ old('tanggal_turun') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Surat Sehat (opsional)</label>
                                <input type="file" name="surat_sehat" class="form-control">
                                <small class="text-muted">File gambar (jpg/jpeg/png), berlaku hingga tanggal pendakian.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="metode_pembayaran" id="metode_pembayaran" class="form-select" required>
                                    <option value="bayar di pos" {{ old('metode_pembayaran', 'bayar di pos') === 'bayar di pos' ? 'selected' : '' }}>Bayar di Pos</option>
                                    <option value="transfer" {{ old('metode_pembayaran') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                                </select>
                                <small class="text-muted">Pilih cara pembayaran yang akan digunakan.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bukti Pembayaran (khusus transfer)</label>
                                <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                <small class="text-muted">Unggah struk transfer (jpg/png/pdf). Wajib bila memilih transfer.</small>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h5 class="fw-bold mb-1">Anggota Lain</h5>
                                <p class="text-muted small mb-0">Form anggota akan muncul otomatis ketika jumlah anggota lebih dari 1.</p>
                            </div>
                        </div>
                        <div id="anggota-container" class="row g-3">
                            {{-- anggota dynamic --}}
                        </div>
                        <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Kirim Registrasi Pendakian</button>
                            <a href="{{ route('reservasi.index') }}" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('anggota-container');
    const jumlahInput = document.getElementById('jumlah_anggota');
    const oldAnggotaRaw = document.getElementById('old-anggota-json')?.textContent;
    const oldAnggota = oldAnggotaRaw ? JSON.parse(oldAnggotaRaw) : [];
    const metodeSelect = document.getElementById('metode_pembayaran');
    const buktiInput = document.getElementById('bukti_pembayaran');

    function renderAnggota() {
        const jumlah = Math.max(1, parseInt(jumlahInput.value || '1', 10));
        const anggotaCount = Math.max(0, jumlah - 1);
        container.innerHTML = '';

        for (let i = 0; i < anggotaCount; i++) {
            const data = oldAnggota[i] || {};
            const wrapper = document.createElement('div');
            wrapper.className = 'col-12 anggota-item';
            wrapper.innerHTML = `
                <div class="card border-0 shadow-sm mb-2">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <h6 class="fw-bold mb-0">Anggota ${i + 1}</h6>
                    </div>
                    <div class="row g-2">
                      <div class="col-md-6">
                        <label class="form-label">Nama</label>
                        <input type="text" name="anggota[${i}][nama]" class="form-control" required value="${data.nama ?? ''}">
                      </div>
                      <div class="col-md-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="anggota[${i}][jenis_kelamin]" class="form-select" required>
                          <option value="">Pilih</option>
                          <option value="Laki-laki" ${data.jenis_kelamin === 'Laki-laki' ? 'selected' : ''}>Laki-laki</option>
                          <option value="Perempuan" ${data.jenis_kelamin === 'Perempuan' ? 'selected' : ''}>Perempuan</option>
                        </select>
                      </div>
                      <div class="col-md-3">
                        <label class="form-label">Usia</label>
                        <input type="number" name="anggota[${i}][usia]" class="form-control" min="1" value="${data.usia ?? ''}" required>
                      </div>
                      <div class="col-md-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="anggota[${i}][no_hp]" class="form-control" value="${data.no_hp ?? ''}" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="anggota[${i}][alamat]" class="form-control" value="${data.alamat ?? ''}" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">No HP Keluarga</label>
                        <input type="text" name="anggota[${i}][no_hp_keluarga]" class="form-control" value="${data.no_hp_keluarga ?? ''}">
                      </div>
                    </div>
                  </div>
                </div>
            `;
            container.appendChild(wrapper);
        }
    }

    jumlahInput.addEventListener('input', renderAnggota);
    renderAnggota();

    function toggleBuktiPembayaran() {
        if (!metodeSelect || !buktiInput) return;
        const isTransfer = metodeSelect.value === 'transfer';
        buktiInput.required = isTransfer;
    }

    if (metodeSelect) {
        metodeSelect.addEventListener('change', toggleBuktiPembayaran);
        toggleBuktiPembayaran();
    }
});
</script>
@endpush
@endsection
