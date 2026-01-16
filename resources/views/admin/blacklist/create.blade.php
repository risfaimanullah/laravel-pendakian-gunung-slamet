@extends('layouts.admin')
@section('title', 'Blacklist Pendaki')
@section('content')
<div class="container-fluid">
    <h3>Blacklist Pendaki: {{ $pendaki->nama_lengkap }}</h3>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.blacklist.store') }}" method="POST">
                @csrf
                <input type="hidden" name="pendaki_id" value="{{ $pendaki->id }}">

                <div class="alert alert-info">
                    <p><strong>Nama:</strong> {{ $pendaki->nama_lengkap }}</p>
                    <p><strong>No. Identitas:</strong> {{ $pendaki->nomor_identitas }}</p>
                </div>

                <div class="mb-3">
                    <label for="alasan" class="form-label">Alasan Blacklist</label>
                    <textarea class="form-control" id="alasan" name="alasan" rows="3" required>{{ old('alasan') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label for="tanggal_berakhir" class="form-label">Tanggal Berakhir (Opsional)</label>
                    <input type="date" class="form-control" id="tanggal_berakhir" name="tanggal_berakhir" value="{{ old('tanggal_berakhir') }}">
                </div>

                <button type="submit" class="btn btn-danger">Simpan</button>
            </form>

        </div>
    </div>
</div>
@endsection
