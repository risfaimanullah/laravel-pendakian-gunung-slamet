@extends('layouts.landing')

@section('content')
@include('partials.page-hero', ['title' => 'Berita'])
<div class="container py-5">
    <h2 class="mb-3">{{ $berita->judul }}</h2>
    <p class="text-muted">
        <small>
            {{ $berita->created_at->format('d M Y') }}
            | Dibuat oleh: {{ $berita->admin->username ?? 'Admin' }}
        </small>
    </p>

    @if($berita->gambar)
        <img src="{{ asset('storage/' . $berita->gambar) }}" 
             class="img-fluid rounded mb-4" 
             alt="{{ $berita->judul }}">
    @endif

    <div class="berita-content">
        {!! nl2br(e($berita->deskripsi)) !!}
    </div>

    <div class="mt-4">
        <a href="{{ route('berita.index') }}" class="btn btn-secondary">Kembali ke Semua Berita</a>
    </div>
</div>
@endsection
