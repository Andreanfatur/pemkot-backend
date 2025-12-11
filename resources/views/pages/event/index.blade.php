@extends('layouts.app') 

@section('title', 'Jadwal Event dan Kegiatan')

@section('content')
<header class="event-header">
    <div class="container-wrapper">
        <h1>Jadwal Event Kota</h1>
    </div>
</header>

<main class="container-wrapper p-6 mt-8">
    
    <h1 class="main-title">
        Event & Kegiatan Mendatang
    </h1>

    <div class="event-list">
        @forelse ($events as $event)
            <div class="event-card">
                
                {{-- Bagian Gambar --}}
                <div class="card-media">
                    <img 
                        src="{{ asset('storage/' . $event->gambar) }}" 
                        onerror="this.onerror=null;this.src='https://placehold.co/600x400/3B82F6/FFFFFF?text=Event';" 
                        alt="{{ $event->judul }}" 
                        class="card-image"
                    >
                </div>

                {{-- Bagian Konten --}}
                <div class="card-content">
                    <div>
                        {{-- Tanggal --}}
                        <div class="card-date-info">
                            <i class="far fa-calendar-alt"></i>
                            {{-- Menampilkan rentang tanggal jika ada --}}
                            @if ($event->tanggal_mulai && $event->tanggal_selesai)
                                {{ \Carbon\Carbon::parse($event->tanggal_mulai)->translatedFormat('d F') }} - {{ \Carbon\Carbon::parse($event->tanggal_selesai)->translatedFormat('d F Y') }}
                            @elseif($event->tanggal_mulai)
                                {{ \Carbon\Carbon::parse($event->tanggal_mulai)->translatedFormat('l, d F Y') }}
                            @else
                                (Tanggal Belum Ditentukan)
                            @endif
                        </div>
                        
                        {{-- Judul --}}
                        <h2 class="card-title">
                            {{ $event->judul }}
                        </h2>
                        
                        {{-- Kegiatan / Deskripsi Singkat --}}
                        <p class="card-excerpt">
                            {{ \Illuminate\Support\Str::limit(strip_tags($event->kegiatan), 200, '...') }}
                        </p>
                    </div>

                    {{-- Tombol Detail --}}
                    <a href="{{ route('event.show', $event->id) }}" class="card-button">
                        Lihat Detail Event <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="far fa-frown-open"></i>
                <p>Saat ini belum ada jadwal event mendatang.</p>
            </div>
        @endforelse
    </div>
</main>

<footer class="event-footer">
    <p>&copy; 2025 Website Pemerintah Kota</p>
</footer>
@endsection