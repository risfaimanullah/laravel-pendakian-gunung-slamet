@extends('layouts.admin')
@section('title','Kuota Pendakian')

@section('content')
<div class="row">
    <div class="col-lg-5">
        <div class="card elevation-2">
            <div class="card-header">
                <h5 class="card-title mb-0">Atur Kuota Harian</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kuota.store') }}" method="POST" class="row g-3">
                    @csrf
                    <input type="hidden" name="mode" value="day">
                    <div class="col-12">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required value="{{ old('tanggal', now()->toDateString()) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Kuota Total</label>
                        <input type="number" name="kuota_total" class="form-control" min="0" required value="{{ old('kuota_total', 0) }}">
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-save me-1"></i> Simpan/Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card elevation-2">
            <div class="card-header">
                <h5 class="card-title mb-0">Kuota Bulanan</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.kuota.store') }}" class="row g-2 mb-3">
                    @csrf
                    <input type="hidden" name="mode" value="month">
                    <div class="col-md-6">
                        <label class="form-label">Pilih Bulan</label>
                        <input type="month" name="bulan" class="form-control" value="{{ $selectedMonth }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kuota Total / Hari</label>
                        <input type="number" name="kuota_total_bulan" class="form-control" min="0" required value="{{ old('kuota_total_bulan', 0) }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-primary w-100" type="submit"><i class="fas fa-save me-1"></i> Buat/Update Bulan</button>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <a href="{{ route('admin.kuota.index') }}" class="btn btn-outline-secondary w-100">Reset Filter</a>
                    </div>
                </form>
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Filter Bulan</label>
                        <input type="month" name="bulan" class="form-control" value="{{ $selectedMonth }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-outline-primary w-100" type="submit"><i class="fas fa-search me-1"></i> Tampilkan</button>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <a href="{{ route('admin.kuota.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Kuota Total</th>
                                <th>Kuota Sisa</th>
                                <th>Status</th>
                                <th>Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kuotas as $k)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</td>
                                    <td>{{ $k->kuota_total }}</td>
                                    <td>{{ $k->computed_sisa ?? $k->kuota_sisa }}</td>
                                    <td>
                                        @if(($k->is_full ?? false) || ($k->computed_sisa ?? $k->kuota_sisa) <= 0)
                                            <span class="badge bg-danger">Penuh</span>
                                        @else
                                            <span class="badge bg-success">Tersedia</span>
                                        @endif
                                    </td>
                                    <td>{{ $k->updated_at?->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Belum ada data kuota.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $kuotas->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
