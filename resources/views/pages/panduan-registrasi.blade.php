@extends('layouts.landing')
@section('title','Panduan Registrasi')

@section('content')
@include('partials.page-hero', ['title' => 'Panduan Registrasi Akun'])
<section class="py-5 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="mb-4 text-center">
          <h3 class="fw-bold mb-2">Langkah Registrasi Pendaki</h3>
          <p class="text-muted">Ikuti tahapan berikut untuk membuat akun dan menunggu verifikasi admin.</p>
        </div>
        <ol class="list-group list-group-numbered shadow-sm">
          <li class="list-group-item">
            Isi data pribadi sesuai identitas resmi (nama, email, nomor identitas, alamat, kontak).
          </li>
          <li class="list-group-item">
            Pilih kewarganegaraan WNI/WNA dan jenis identitas yang sesuai (KTP/Kartu Pelajar/SIM atau Passport/KIAS).
          </li>
          <li class="list-group-item">
            Unggah foto identitas yang jelas (wajib).
          </li>
          <li class="list-group-item">
            Buat username dan password, lalu kirim formulir.
          </li>
          <li class="list-group-item">
            Login untuk melihat status. Tunggu verifikasi admin sebelum mengajukan Registrasi Pendakian.
          </li>
        </ol>
        <div class="mt-4 d-flex gap-2">
          <a href="{{ route('register') }}" class="btn btn-primary">Mulai Registrasi</a>
          <a href="{{ route('login') }}" class="btn btn-outline-primary">Sudah punya akun? Login</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
