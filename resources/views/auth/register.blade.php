@extends('layouts.landing')
@section('title','Registrasi Pendaki')

@section('content')
@include('partials.page-hero', ['title' => 'Daftar'])
<section class="py-5">
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Kewarganegaraan *</label>
                            <select name="id_kewarganegaraan" class="form-select" required>
                                <option value="WNI" {{ old('id_kewarganegaraan','WNI')=='WNI' ? 'selected' : '' }}>WNI</option>
                                <option value="WNA" {{ old('id_kewarganegaraan')=='WNA' ? 'selected' : '' }}>WNA</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Identitas *</label>
                            <select name="id_identitas" class="form-select" required>
                                @php $opts = ['KTP','Kartu Pelajar','SIM','Passport','KIAS']; @endphp
                                @foreach($opts as $opt)
                                    <option value="{{ $opt }}" {{ old('id_identitas')==$opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Lampiran Identitas *</label>
                            <input type="file" name="foto_identitas" class="form-control" required>
                            <small class="text-muted">jpg/jpeg/png maks 2MB</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap" class="form-control" required value="{{ old('nama_lengkap') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Identitas *</label>
                            <input type="text" name="nomor_identitas" class="form-control" required value="{{ old('nomor_identitas') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No Telepon *</label>
                            <input type="text" name="no_telepon" class="form-control" required value="{{ old('no_telepon') }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat *</label>
                            <input type="text" name="alamat" class="form-control" required value="{{ old('alamat') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jenis Kelamin *</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="Laki-laki" {{ old('jenis_kelamin')=='Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin')=='Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Usia *</label>
                            <input type="number" name="usia" class="form-control" required value="{{ old('usia') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Berat Badan (kg) *</label>
                            <input type="number" name="berat_badan" class="form-control" required value="{{ old('berat_badan') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tinggi Badan (cm) *</label>
                            <input type="number" name="tinggi_badan" class="form-control" required value="{{ old('tinggi_badan') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" class="form-control" required value="{{ old('username') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password *</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-2 mt-4">Kirim Registrasi</button>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100 py-2 mt-2">Sudah punya akun? Login</a>
                </form>

                <div class="alert alert-info mt-3 mb-0">
                    Verifikasi pendaftaran dilakukan pada jam kerja. Pastikan data sesuai identitas.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
