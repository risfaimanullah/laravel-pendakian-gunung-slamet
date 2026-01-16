@extends('layouts.landing')
@section('title','Panduan Registrasi Pendakian')

@section('content')
@include('partials.page-hero', ['title' => 'Panduan Registrasi Pendakian'])

<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <span class="pill mb-2">Panduan</span>
      <h2 class="section-title">Panduan Registrasi Pendakian</h2>
      <p class="text-muted">Ikuti langkah berikut agar pengajuanmu cepat diverifikasi.</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body">
            <h5 class="fw-bold mb-3">Sebelum Daftar</h5>
            <ul class="list-unstyled mb-0">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Siapkan KTP/SIM/Passpor</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pastikan kontak aktif</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Foto identitas jelas</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body">
            <h5 class="fw-bold mb-3">Registrasi</h5>
            <ol class="ps-3 mb-0">
              <li class="mb-2">Buat akun pendaki & unggah identitas.</li>
              <li class="mb-2">Tunggu verifikasi admin.</li>
              <li class="mb-2">Login kembali setelah disetujui.</li>
            </ol>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body">
            <h5 class="fw-bold mb-3">Registrasi Pendakian</h5>
            <ol class="ps-3 mb-0">
              <li class="mb-2">Isi form sesuai jumlah anggota.</li>
              <li class="mb-2">Lengkapi kontak darurat.</li>
              <li class="mb-2">Pantau status Registrasi Pendakian.</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="card shadow-sm border-0 mt-4">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
          <div>
            <h5 class="fw-bold mb-1">Siap memulai?</h5>
            <p class="mb-0 text-muted">Registrasi akun atau ajukan registrasi pendakian jika sudah diverifikasi.</p>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('register') }}" class="btn btn-outline-success">Registrasi</a>
            <a href="{{ route('reservasi.create') }}" class="btn btn-primary">Form Registrasi Pendakian</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
