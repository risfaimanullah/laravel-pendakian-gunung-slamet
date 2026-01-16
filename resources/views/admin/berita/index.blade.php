@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page-title', 'Kelola Berita')

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Kelola Berita</h3>
            <a href="{{ route('admin.berita.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Tambah Berita Baru</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Dibuat Oleh</th>
                            <th>Deskripsi</th>
                            <th>Gambar</th>
                            <th>Tanggal</th>
                            <th style="width:160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($beritas as $item)
                            <tr>
                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->admin->name ?? 'Admin' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 80) }}</td>
                                <td>
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/'.$item->gambar) }}" width="100" class="img-thumbnail">
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </td>
                               <td>{{ $item->created_at?->format('d-m-Y') }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('admin.berita.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.berita.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada berita</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            {{ $beritas->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
