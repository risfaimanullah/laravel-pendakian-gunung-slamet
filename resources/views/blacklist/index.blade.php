@extends('layouts.landing') {{-- Menggunakan layout publik --}}

@section('title', 'Daftar Blacklist Pendakian')

@section('content')
@include('partials.page-hero', ['title' => 'Blacklist'])
<div class="container my-5">
    <div class="text-center mb-5">
        <span class="pill pill-danger mb-2 d-inline-block">Blacklist</span>
        <p class="text-muted">Berikut adalah daftar individu yang tidak diizinkan melakukan pendakian untuk sementara waktu karena melanggar peraturan.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Nomor Identitas</th>
                            <th>Alasan</th>
                            <th>Blacklist Mulai</th>
                            <th>Blacklist Berakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blacklists as $item)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-start fw-semibold">{{ $item->nama_lengkap }}</td>
                                <td>{{ $item->nomor_identitas }}</td>
                                <td>{{ $item->blacklist_reason }}</td>
                                <td>{{ $item->blacklist_start ? \Carbon\Carbon::parse($item->blacklist_start)->isoFormat('D MMM YYYY') : '-' }}</td>
                                <td>
                                    {{ $item->blacklist_end ? \Carbon\Carbon::parse($item->blacklist_end)->isoFormat('D MMM YYYY') : 'Permanen' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Saat ini tidak ada data blacklist.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
