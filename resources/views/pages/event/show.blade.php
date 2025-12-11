@extends('layouts.app')

@section('title', $event->judul)

@section('content')

<main class="container-wrapper p-6 mt-8">
    <a href="{{ route('event.index') }}" class="back-link-bottom">&larr; Kembali ke Daftar Event</a>

    <div class="detail-wrapper mt-4">

        {{-- Gambar Utama --}}
        <img 
            src="{{ asset('storage/' . $event->gambar) }}" 
            onerror="this.onerror=null;this.src='https://placehold.co/1000x400/2563EB/FFFFFF?text=Event+Detail';" 
            alt="{{ $event->judul }}" 
            class="detail-header-image"
        >

        <h1 class="detail-title">{{ $event->judul }}</h1>

        {{-- Detail Info Grid --}}
        <div class="detail-info-grid">
            
            {{-- Waktu Pelaksanaan --}}
            <div class="info-item">
                <i class="fas fa-calendar-alt info-icon"></i>
                <span>
                    @if ($event->tanggal_mulai && $event->tanggal_selesai && $event->tanggal_mulai != $event->tanggal_selesai)
                        Tanggal: {{ \Carbon\Carbon::parse($event->tanggal_mulai)->translatedFormat('d F') }} - {{ \Carbon\Carbon::parse($event->tanggal_selesai)->translatedFormat('d F Y') }}
                    @elseif($event->tanggal_mulai)
                        Tanggal: {{ \Carbon\Carbon::parse($event->tanggal_mulai)->translatedFormat('l, d F Y') }}
                    @endif
                </span>
            </div>

            {{-- Jam Detail --}}
            <div class="info-item">
                <i class="fas fa-clock info-icon"></i>
                <span>Waktu: {{ $event->detail_waktu ?: 'Lihat Jadwal Rinci' }}</span>
            </div>
            
            {{-- Lokasi Detail --}}
            <div class="info-item">
                <i class="fas fa-map-marker-alt info-icon"></i>
                <span>Lokasi: {{ $event->detail_lokasi ?: 'Lokasi Akan Diumumkan' }}</span>
            </div>

            {{-- Status Prioritas --}}
            <div class="info-item">
                <i class="fas fa-star info-icon"></i>
                <span>Status: {{ $event->prioritas_landing_page ? 'Prioritas Landing Page' : 'Kegiatan Biasa' }}</span>
            </div>
        </div>

        {{-- Deskripsi Kegiatan --}}
        <div class="content-section">
            <h2>Deskripsi Event</h2>
            <p>{{ $event->deskripsi ?: $event->kegiatan }}</p>
        </div>

        {{-- Jadwal Rinci --}}
        @if ($event->jadwal)
        <div class="content-section">
            <h2>Jadwal Rinci Acara</h2>
            <pre>{{ $event->jadwal }}</pre>
        </div>
        @endif
        
        {{-- Link Google Maps --}}
        @if ($event->link_google_maps)
        <div class="content-section">
            <h2>Peta Lokasi</h2>
            <p>Klik tombol di bawah ini untuk melihat lokasi event di Google Maps.</p>
            <a href="{{ $event->link_google_maps }}" target="_blank" rel="noopener noreferrer" class="map-link">
                <i class="fas fa-globe-americas mr-2"></i> Buka Google Maps
            </a>
        </div>
        @endif
    </div>
    
    <a href="{{ route('event.index') }}" class="back-link-bottom">&larr; Kembali ke Daftar Event</a>
</main>
@endsection