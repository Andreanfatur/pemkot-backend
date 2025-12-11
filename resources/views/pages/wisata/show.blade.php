@extends('layouts.app') 
{{-- Asumsi Anda menggunakan layout bernama 'layouts/app.blade.php' --}}

@section('title', $wisata->nama) 
{{-- Judul halaman adalah nama tempat wisata --}}

@section('content')
<div class="wisata-show-container">
    
    {{-- HEADER DAN JUDUL --}}
    <div class="wisata-header">
        <h1 class="wisata-title">{{ $wisata->nama }}</h1>
        <p class="wisata-location">
            📍 **Lokasi:** {{ $wisata->lokasi }}
        </p>
        
        {{-- Jika ada kolom prioritas, bisa ditampilkan di sini --}}
        @if ($wisata->prioritas_landing_page)
        <span class="badge-priority">⭐ Destinasi Pilihan</span>
        @endif
    </div>

    {{-- GAMBAR UTAMA --}}
    <div class="wisata-main-image">
        @if ($wisata->gambar)
            {{-- Tampilkan gambar dari storage --}}
            <img src="{{ asset('storage/' . $wisata->gambar) }}" alt="Gambar {{ $wisata->nama }}">
        @else
            {{-- Tampilkan gambar placeholder jika tidak ada --}}
            <img src="{{ asset('images/default-wisata-large.jpg') }}" alt="Gambar Default">
        @endif
    </div>

    {{-- DESKRIPSI DAN KONTEN --}}
    <div class="wisata-content">
        <h2>Deskripsi Lengkap</h2>
        <div class="wisata-deskripsi">
            {{-- Menggunakan nl2br untuk menjaga format baris baru jika disimpan sebagai teks biasa --}}
            {!! nl2br(e($wisata->deskripsi)) !!}
        </div>
        
        {{-- Bagian tambahan, jika ada link peta di masa depan --}}
        {{-- @if ($wisata->link_google_maps)
        <div class="wisata-map-link">
            <h3>Lihat Peta</h3>
            <a href="{{ $wisata->link_google_maps }}" target="_blank" class="map-link-btn">
                Arahkan ke Lokasi 🗺️
            </a>
        </div>
        @endif --}}
        
    </div>
    
    {{-- TOMBOL KEMBALI --}}
    <div class="back-link">
        <a href="{{ route('wisata.index') }}">← Kembali ke Daftar Wisata</a>
    </div>
</div>
@endsection
