<section id="berita" class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="pill mb-2">Berita</span>
            <h2 class="section-title">Berita Terbaru</h2>
        </div>

        <div class="row g-4">
            @foreach($beritas->take(3) as $berita)
                <div class="col-md-4">
                    @php
                        $delay = number_format($loop->index * 0.12, 2, '.', '');
                    @endphp
                    <div class="card border-0 shadow h-100 reveal-on-scroll" data-anim-delay="{{ $delay }}">
                        @if($berita->gambar)
                            <div class="ratio ratio-16x9">
                                <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-100 h-100 object-fit-cover rounded-top" alt="{{ $berita->judul }}">
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted small mb-1">
                                {{ $berita->created_at->format('d M Y') }}
                            </p>
                            <h5 class="fw-bold">{{ $berita->judul }}</h5>
                            <p class="text-muted mb-3">{{ \Illuminate\Support\Str::limit($berita->deskripsi, 100) }}</p>
                            <a href="{{ route('berita.show', $berita->id) }}" class="btn btn-outline-primary btn-sm mt-auto">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('berita.index') }}" class="btn btn-success">Lihat Semua Berita</a>
        </div>
    </div>
</section>
