@extends('layouts.app') 

@section('title', $event->judul)

@section('content')
<div class="event-show-container">
    <h1 class="event-title">{{ $event->judul }}</h1>
    
    <div class="event-header-info">
        <p class="event-date">
            📅 Tanggal: **{{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l, d F Y') }}**
        </p>
        @if ($event->detail_lokasi)
        <p class="event-location">
            📍 Lokasi: **{{ $event->detail_lokasi }}**
        </p>
        @endif
    </div>

    @if ($event->gambar)
    <div class="event-main-image">
        <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->judul }}">
    </div>
    @endif

    <div class="event-content">
        <h2>Kegiatan Utama</h2>
        <p>{!! nl2br(e($event->kegiatan)) !!}</p>
        
        @if ($event->deskripsi)
        <hr>
        <h2>Deskripsi Lengkap</h2>
        <p>{!! nl2br(e($event->deskripsi)) !!}</p>
        @endif
        
        @if ($event->jadwal)
        <hr>
        <h2>Jadwal Acara</h2>
        {{-- Asumsi jadwal disimpan sebagai teks dengan baris baru --}}
        <pre class="event-jadwal">{!! nl2br(e($event->jadwal)) !!}</pre>
        @endif

        @if ($event->link_google_maps)
        <hr>
        <div class="location-map">
            <h3>Peta Lokasi</h3>
            <a href="{{ $event->link_google_maps }}" target="_blank" class="map-link">
                Lihat di Google Maps 🗺️
            </a>
            {{-- Anda bisa embed peta di sini, tapi saya berikan link saja untuk kesederhanaan --}}
        </div>
        @endif
    </div>
    
    <div class="back-link">
        <a href="{{ route('events.index') }}">← Kembali ke Daftar Event</a>
    </div>
</div>
@endsection