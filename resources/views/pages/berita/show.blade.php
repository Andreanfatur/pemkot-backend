@extends('layouts.app')

@section('title', $berita->judul)

@section('content')
<div class="berita-detail-wrapper">
    <h1 class="berita-detail-header">{{ $berita->judul }}</h1>
    
    <p class="berita-date-info">Dipublikasikan pada: {{ $berita->created_at->format('d F Y') }}</p>

    @if ($berita->gambar_utama)
        <img src="{{ asset('storage/' . $berita->gambar_utama) }}" alt="{{ $berita->judul }}" class="berita-detail-image">
    @endif
    
    {{-- Konten Dinamis dengan Styling Mirip Prose --}}
    <div class="berita-content-body">
        {!! $berita->konten !!} 
    </div>

    <div class="berita-return-section">
        <a href="{{ route('berita.index') }}" class="berita-return-link">
            &larr; Kembali ke Daftar Berita
        </a>
    </div>
</div>
@endsection