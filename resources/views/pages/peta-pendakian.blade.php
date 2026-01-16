@extends('layouts.landing')
@section('title','Peta Pendakian')

@section('content')
  @include('partials.page-hero', ['title' => 'Peta Pendakian'])

  <section class="py-5" style="background:#f8f8f8;">
    <div class="container">
      <div class="text-center mb-4">
        <span class="pill mb-2">Peta</span>
        <h2 class="section-title">Peta Pendakian</h2>
        <p class="text-muted mb-0">Pastikan jalur yang dipilih sesuai dengan aturan dan kondisi terbaru.</p>
      </div>
      <div class="card shadow-sm border-0">
        <div class="card-body text-center">
          <img src="{{ asset('images/jejak.jpeg') }}" alt="Peta Pendakian" class="img-fluid rounded" style="max-height:620px; object-fit:cover;">
        </div>
      </div>
    </div>
  </section>
@endsection
