@extends('layouts.user') 
@section('title', 'Profil Pendaki')

@section('content')
@include('partials.page-hero', ['title' => 'Profil Pendaki'])
<div class="container my-5">
    @php
        $statusCode = (int) $pendaki->is_verified;
        $statusMap = [
            0 => ['text' => 'Menunggu Persetujuan Admin', 'class' => 'warning text-dark'],
            1 => ['text' => 'Terverifikasi', 'class' => 'success'],
        ];
        $status = $statusMap[$statusCode] ?? ['text' => 'Menunggu Persetujuan Admin', 'class' => 'info'];
        if (!empty($blacklisted)) {
            $status = ['text' => 'Terblacklist', 'class' => 'danger'];
        }
    @endphp

    <div class="row g-4">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="col-12">
            <div class="card shadow-sm border border-success mb-3">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="fw-bold mb-1">Ringkasan Data Pendaki</h5>
                            <div class="small text-muted">Kode: {{ $pendaki->kode_pendaki }}</div>
                        </div>
                        <span class="badge bg-{{ $status['class'] }} align-self-center">{{ $status['text'] }}</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3"><span class="text-muted small">Kewarganegaraan</span><div class="fw-semibold">{{ $pendaki->id_kewarganegaraan }}</div></div>
                        <div class="col-md-3"><span class="text-muted small">Jenis Identitas</span><div class="fw-semibold">{{ $pendaki->id_identitas }}</div></div>
                        <div class="col-md-3"><span class="text-muted small">Nomor Identitas</span><div class="fw-semibold">{{ $pendaki->nomor_identitas }}</div></div>
                        <div class="col-md-3"><span class="text-muted small">Email</span><div class="fw-semibold">{{ $pendaki->email }}</div></div>
                        <div class="col-md-3"><span class="text-muted small">No. Telepon</span><div class="fw-semibold">{{ $pendaki->no_telepon }}</div></div>
                        <div class="col-md-3"><span class="text-muted small">Jenis Kelamin</span><div class="fw-semibold">{{ $pendaki->jenis_kelamin }}</div></div>
                        <div class="col-md-3"><span class="text-muted small">Usia</span><div class="fw-semibold">{{ $pendaki->usia }} th</div></div>
                        <div class="col-md-3"><span class="text-muted small">Berat Badan</span><div class="fw-semibold">{{ $pendaki->berat_badan }} kg</div></div>
                        <div class="col-md-3"><span class="text-muted small">Tinggi Badan</span><div class="fw-semibold">{{ $pendaki->tinggi_badan }} cm</div></div>
                        <div class="col-md-6"><span class="text-muted small">Alamat</span><div class="fw-semibold">{{ $pendaki->alamat }}</div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm border border-success">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
                        <div>
                            <h4 class="fw-bold mb-1">Edit Profil Pendaki</h4>
                            <div class="small text-muted">Lengkapi data sesuai identitas resmi. Status akan diperiksa admin.</div>
                        </div>
                        <span class="badge bg-{{ $status['class'] }} align-self-center">{{ $status['text'] }}</span>
                    </div>

                    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        @method('PUT')

                        <div class="col-md-4">
                            <label class="form-label">Kewarganegaraan *</label>
                            <select name="id_kewarganegaraan" class="form-select" required>
                                <option value="WNI" {{ old('id_kewarganegaraan', $pendaki->id_kewarganegaraan) == 'WNI' ? 'selected' : '' }}>WNI</option>
                                <option value="WNA" {{ old('id_kewarganegaraan', $pendaki->id_kewarganegaraan) == 'WNA' ? 'selected' : '' }}>WNA</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Identitas *</label>
                            @php $opts = ['KTP','Kartu Pelajar','SIM','Passport','KIAS']; @endphp
                            <select name="id_identitas" class="form-select" required>
                                @foreach($opts as $opt)
                                    <option value="{{ $opt }}" {{ old('id_identitas', $pendaki->id_identitas) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Lampiran Identitas</label>
                            <input type="file" name="foto_identitas" class="form-control">
                            @if ($pendaki->foto_identitas)
                                <small class="d-block mt-2"><a href="{{ Storage::url($pendaki->foto_identitas) }}" target="_blank">Lihat lampiran saat ini</a></small>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pendaki->nama_lengkap) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $pendaki->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" value="{{ old('username', $user->username ?? '') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kata Sandi Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                            <small class="text-muted">Isi jika ingin mengubah password akun.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No Telepon</label>
                            <input type="text" name="no_telepon" value="{{ old('no_telepon', $pendaki->no_telepon) }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="Laki-laki" {{ old('jenis_kelamin', $pendaki->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $pendaki->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat *</label>
                            <input type="text" name="alamat" class="form-control" required value="{{ old('alamat', $pendaki->alamat) }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Usia *</label>
                            <input type="number" name="usia" class="form-control" required value="{{ old('usia', $pendaki->usia) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Berat Badan (kg) *</label>
                            <input type="number" name="berat_badan" class="form-control" required value="{{ old('berat_badan', $pendaki->berat_badan) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tinggi Badan (cm) *</label>
                            <input type="number" name="tinggi_badan" class="form-control" required value="{{ old('tinggi_badan', $pendaki->tinggi_badan) }}">
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-success px-4">Simpan Profil</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
