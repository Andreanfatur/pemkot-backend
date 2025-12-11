@extends('layouts.app') 
{{-- Asumsi Anda menggunakan layout bernama 'app.blade.php' --}}

@section('title', 'Daftar Event')

@section('content')
<div class="event-index-container">
    <h1 class="page-title">Daftar Event Kami</h1>
    
    <div class="events-list">
        @forelse ($events as $event)
        <div class="event-card">
            <div class="event-image-wrapper">
                {{-- Tampilkan gambar jika ada --}}
                @if ($event->gambar)
                    <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->judul }}">
                @else
                    <img src="{{ asset('images/default-event.jpg') }}" alt="Gambar Event Default">
                @endif
            </div>
            <div class="event-info">
                <h2 class="event-title">{{ $event->judul }}</h2>
                <p class="event-date">
                    Tanggal: {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d F Y') }}
                </p>
                {{-- Tampilkan kegiatan/deskripsi singkat --}}
                <p class="event-kegiatan">{{ Str::limit($event->kegiatan, 150) }}</p>
                <a href="{{ route('events.show', $event->id) }}" class="detail-button">Lihat Detail</a>
            </div>
        </div>
        @empty
        <p class="no-events">Belum ada event yang tersedia saat ini.</p>
        @endforelse
    </div>
    
    {{-- Tampilkan link pagination --}}
    <div class="pagination-links">
        {{ $events->links() }}
    </div>
</div>
@endsection