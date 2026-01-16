@extends('layouts.landing')

@section('content')
    @include('partials.hero')
    @include('partials.realtime', [
        'weatherData' => $weatherData,
        'sedangMendaki' => $sedangMendaki,
        'totalPendakiAktif' => $totalPendakiAktif,
        'genderCounts' => $genderCounts,
        'kuotaTotal' => $kuotaTotal,
        'kuotaSisa' => $kuotaSisa,
    ])
    @include('partials.berita', ['beritas' => \App\Models\Berita::latest()->take(6)->get()]) 
@endsection
