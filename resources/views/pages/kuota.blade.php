@extends('layouts.landing')
@section('title','Kuota Pendakian')

@section('content')
@include('partials.page-hero', ['title' => 'Kuota Pendakian'])

<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
      <div>
        <span class="pill mb-2">Informasi Kuota</span>
        <p class="text-muted mb-0">Pilih bulan untuk melihat sisa kuota harian.</p>
      </div>
      <form method="GET" class="d-flex align-items-center gap-2">
        <label for="month" class="fw-semibold text-muted mb-0 small">Bulan</label>
        <select name="month" id="month" class="form-select">
          @foreach($months as $m)
            <option value="{{ $m['value'] }}" {{ $selectedMonth === $m['value'] ? 'selected' : '' }}>{{ $m['label'] }}</option>
          @endforeach
        </select>
        <button class="btn btn-primary" type="submit">Terapkan</button>
      </form>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Tanggal</th>
                <th>Kuota Total</th>
                <th>Kuota Sisa</th>
              </tr>
            </thead>
            <tbody>
              @forelse($kuotas as $kuota)
                <tr>
                  @php
                      $tanggal = \Carbon\Carbon::parse($kuota->tanggal);
                      $isBeforeToday = $tanggal->lt(\Carbon\Carbon::today());
                      $total = $kuota->kuota_total ?? 0;
                      $sisa = $kuota->computed_sisa ?? ($kuota->kuota_sisa ?? 0);
                  @endphp
                  <td>{{ \Carbon\Carbon::parse($kuota->tanggal)->translatedFormat('d F Y') }}</td>
                  <td>{{ $total }}</td>
                  <td>{{ $isBeforeToday ? 0 : $sisa }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="3" class="text-center text-muted">Belum ada data kuota untuk bulan ini.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
