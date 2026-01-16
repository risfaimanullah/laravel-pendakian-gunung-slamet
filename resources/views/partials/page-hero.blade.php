@php
    $title = $title ?? '';
    $breadcrumb = $breadcrumb ?? $title;
@endphp

<section
    id="page-hero"
    class="page-hero position-relative d-flex align-items-center"
    style="
        min-height: 360px;
        margin-top: -88px;
        padding-top: 140px;
        background-image: linear-gradient(120deg, rgba(0,0,0,0.45), rgba(0,0,0,0.6)), url('/images/bghero.jpg');
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
    ">
    <div class="container text-white text-center">
        <div class="fade-up">
            <h1 class="fw-bold mb-2" style="letter-spacing:0.5px;">{{ $title }}</h1>
        </div>
        <div class="small fw-semibold fade-up delay-1">
            <a href="{{ route('landing') }}" class="text-white text-decoration-none">Beranda</a>
            <span class="mx-1">&rsaquo;</span>
            <span>{{ $breadcrumb }}</span>
        </div>
    </div>
</section>
