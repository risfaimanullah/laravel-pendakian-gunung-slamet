@extends('layouts.landing')

@section('content')
@include('partials.page-hero', ['title' => 'Berita'])
<div class="container py-5">
    <div class="mb-4">
        <span class="pill mb-2 d-inline-block">Berita</span>
    </div>

    <style>
      .news-card { transition: transform .2s ease, box-shadow .2s ease; }
      .news-card:hover { transform: translateY(-6px); box-shadow: 0 18px 36px rgba(0,0,0,0.12); }
      .news-img-wrap { position: relative; overflow: hidden; border-top-left-radius: 12px; border-top-right-radius: 12px; }
      .news-img-wrap img { width: 100%; height: 180px; object-fit: cover; display: block; }
      .news-date { position: absolute; bottom: 12px; right: 12px; background: rgba(0,0,0,0.65); color: #fff; padding: 6px 12px; border-radius: 999px; font-size: 12px; letter-spacing: 0.2px; }
    </style>

    <div class="row g-4">
        @forelse($beritas as $berita)
            <div class="col-md-4">
                @php
                    $delay = number_format($loop->index * 0.08, 2, '.', '');
                @endphp
                <div class="card shadow rounded-4 h-100 border-0 news-card fade-up" data-anim-delay="{{ $delay }}">
                    @if($berita->gambar)
                        <div class="news-img-wrap">
                            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
                            <span class="news-date">
                                {{ $berita->created_at->format('d M Y') }}
                            </span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h6 class="text-muted small mb-1">By {{ $berita->admin->username ?? 'Admin' }}</h6>
                        <h5 class="card-title mb-2">{{ $berita->judul }}</h5>
                        <p class="card-text text-muted flex-grow-1">
                            {{ \Illuminate\Support\Str::limit(strip_tags($berita->deskripsi), 120) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="badge text-bg-light">Berita</span>
                            <a href="{{ route('berita.show', $berita->id) }}" class="btn btn-sm btn-outline-success">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada berita.</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $beritas->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-anim-delay]').forEach((el) => {
        const delay = el.getAttribute('data-anim-delay');
        if (delay) {
            el.style.animationDelay = `${delay}s`;
        }
    });
});
</script>
@endpush
@endsection
