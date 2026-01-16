@extends('layouts.user')
@section('title', 'Riwayat Pendakian')
@section('content')
@include('partials.page-hero', ['title' => 'Riwayat Pendakian'])
@php
    $statusLabel = [0=>'Diajukan',1=>'Disetujui',2=>'Sedang Mendaki',5=>'Turun',3=>'Selesai',4=>'Ditolak',6=>'Dibatalkan'];
    $statusBadge = [0=>'secondary',1=>'success',2=>'info',5=>'warning',3=>'primary',4=>'danger',6=>'dark'];
@endphp
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="pill mb-2 d-inline-block">Pendakian</span>
            <h2 class="section-title mb-1">Riwayat Pendakian</h2>
            <p class="text-muted mb-0">Lihat pengajuan pendakian yang sudah Anda buat.</p>
        </div>
        <a href="{{ route('reservasi.create') }}" class="btn btn-primary">Buat Pendakian Baru</a>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Pendaki</th>
                            <th>Kode Pendakian</th>
                            <th>Nama Ketua</th>
                            <th>Jumlah Anggota</th>
                            <th>Tgl Naik</th>
                            <th>Tgl Turun</th>
                            <th>No. Telepon</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reservasis as $reservasi)
                            <tr>
                                <td class="fw-semibold">{{ $reservasi->pendaki->nama_lengkap ?? $reservasi->nama }}</td>
                                <td>{{ $reservasi->kode_reservasi }}</td>
                                <td>{{ $reservasi->nama }}</td>
                                <td>{{ $reservasi->jumlah_anggota ?? 0 }} org</td>
                                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_naik)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($reservasi->tanggal_turun)->format('d M Y') }}</td>
                                <td>{{ $reservasi->no_telepon }}</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="badge bg-{{ $statusBadge[$reservasi->status] ?? 'secondary' }}">{{ $statusLabel[$reservasi->status] ?? $reservasi->status }}</span>
                                        @if((int) $reservasi->status === 4 && $reservasi->alasan_penolakan)
                                            <small class="text-danger mt-1">Alasan: {{ $reservasi->alasan_penolakan }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">{{ ucfirst($reservasi->metode_pembayaran ?? 'bayar di pos') }}</span>
                                        <small class="{{ $reservasi->bukti_pembayaran ? 'text-success' : 'text-muted' }}">
                                            {{ $reservasi->bukti_pembayaran ? 'Bukti terunggah' : 'Belum ada bukti' }}
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap align-items-start gap-2">
                                        @if(in_array((int) $reservasi->status, [0,1], true))
                                            <form action="{{ route('reservasi.cancel', $reservasi) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan pendakian ini?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                            </form>
                                        @endif
                                        @if(in_array((int) $reservasi->status, [2,5], true))
                                            <a href="{{ route('reservasi.laporan', $reservasi) }}" class="btn btn-sm btn-outline-info">Laporan Pendakian</a>
                                        @endif
                                        @php $canPrint = in_array((int) $reservasi->status, [1,2,3,5], true); @endphp
                                        <a href="{{ $canPrint ? route('reservasi.print', $reservasi) : '#' }}"
                                           class="btn btn-sm btn-success {{ $canPrint ? '' : 'disabled' }}"
                                           @unless($canPrint) aria-disabled="true" @endunless>
                                            Cetak Bukti
                                        </a>
                                        @if((int) $reservasi->status === 2)
                                            <form action="{{ route('reservasi.status', $reservasi) }}" method="POST" onsubmit="return confirm('Tandai sudah turun?')">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="aksi" value="turun">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">Tandai Turun</button>
                                            </form>
                                        @endif
                                        @if(in_array((int) $reservasi->status, [2,5], true))
                                            <form action="{{ route('reservasi.status', $reservasi) }}" method="POST" onsubmit="return confirm('Tandai pendakian selesai?')">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="aksi" value="selesai">
                                                <button type="submit" class="btn btn-sm btn-outline-success">Tandai Selesai</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted">Anda belum memiliki riwayat pendakian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $reservasis->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
