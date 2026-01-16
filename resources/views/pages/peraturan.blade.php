@extends('layouts.landing')
@section('title','Peraturan Pendakian')

@section('content')
  @include('partials.page-hero', ['title' => 'Peraturan Pendakian'])

  <section class="py-5" style="background:#f8f8f8;">
    <div class="container">
      <div class="row g-3 align-items-stretch">
        <div class="col-md-6">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-2 d-flex align-items-center justify-content-center" style="min-height: 360px; background:#f3f3f3;">
              <img src="{{ asset('images/tes.jpeg') }}" alt="Peraturan 1" class="img-fluid rounded" style="max-height: 340px; width:100%; object-fit: contain;">
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-2 d-flex align-items-center justify-content-center" style="min-height: 360px; background:#f3f3f3;">
              <img src="{{ asset('images/tektok.jpg') }}" alt="Peraturan 2" class="img-fluid rounded" style="max-height: 340px; width:100%; object-fit: contain;">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
