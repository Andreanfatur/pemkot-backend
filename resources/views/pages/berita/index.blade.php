@extends('layouts.app') 

@section('title', 'Daftar Berita Terbaru')

@section('content')
<div class="container berita-container">
    <h1 class="berita-title">Berita dan Pengumuman</h1>
    
    <div class="berita-grid">
        @forelse ($beritas as $berita)
            <div class="berita-card">
                
                <div class="berita-image-wrapper">
                    @if ($berita->gambar_utama)
                        <img src="{{ asset('storage/' . $berita->gambar_utama) }}" alt="{{ $berita->judul }}" class="berita-image">
                    @else
                        <div class="berita-image-placeholder">No Image</div>
                    @endif
                </div>
                
                <div class="berita-content">
                    <p class="berita-date">{{ $berita->created_at->format('d M Y') }}</p>
                    <a href="{{ route('berita.show', $berita->slug) }}" class="berita-link">
                        {{ $berita->judul }}
                    </a>
                    <p class="berita-excerpt">
                        {{ \Illuminate\Support\Str::limit(strip_tags($berita->konten), 100) }}
                    </p>
                </div>
            </div>
        @empty
            <p class="text-gray-500">Tidak ada berita yang ditemukan.</p>
        @endforelse
    </div>
    
    <div class="pagination-wrapper">
        {{ $beritas->links() }}
    </div>
</div>
@endsection