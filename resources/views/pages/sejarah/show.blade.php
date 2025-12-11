@extends('layouts.app') 
{{-- Asumsi Anda menggunakan layout bernama 'layouts/app.blade.php' --}}

@section('title', $sejarah->judul) 
{{-- Judul halaman adalah judul cerita sejarah --}}

@section('content')
<div class="sejarah-show-container">
    
    {{-- HEADER DAN JUDUL --}}
    <div class="sejarah-header">
        <h1 class="sejarah-title">{{ $sejarah->judul }}</h1>
        
        {{-- Status dan waktu update --}}
        <p class="sejarah-meta">
            Diposting: {{ $sejarah->created_at->translatedFormat('d F Y') }} | Terakhir diperbarui: {{ $sejarah->updated_at->diffForHumans() }}
        </p>
        
        {{-- Tampilkan badge jika merupakan prioritas --}}
        @if ($sejarah->prioritas_landing_page)
        <span class="badge-priority">✨ Cerita Unggulan</span>
        @endif
    </div>

    {{-- GAMBAR UTAMA --}}
    <div class="sejarah-main-image">
        @if ($sejarah->gambar)
            {{-- Tampilkan gambar dari storage --}}
            <img src="{{ asset('storage/' . $sejarah->gambar) }}" alt="Gambar {{ $sejarah->judul }}">
        @else
            {{-- Tampilkan gambar placeholder jika tidak ada --}}
            <img src="{{ asset('images/default-sejarah-large.jpg') }}" alt="Gambar Sejarah Default">
        @endif
    </div>

    {{-- KONTEN CERITA --}}
    <div class="sejarah-content">
        <h2>Kisah Lengkap</h2>
        <div class="sejarah-cerita">
            {{-- Menggunakan nl2br untuk menjaga format baris baru dan e() untuk keamanan --}}
            {!! nl2br(e($sejarah->cerita)) !!}
        </div>
        
    </div>
    
    {{-- TOMBOL KEMBALI --}}
    <div class="back-link">
        <a href="{{ route('sejarah.index') }}">← Kembali ke Daftar Cerita Sejarah</a>
    </div>
</div>
@endsection

@push('styles')
{{-- Anda mungkin memerlukan file CSS terpisah untuk styling yang lebih detail, atau tambahkan di bawah ini --}}
<style>
/* Contoh CSS Sederhana untuk Sejarah Show */
.sejarah-show-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.sejarah-title {
    color: #4A148C; /* Warna ungu */
    font-size: 2.5rem;
    margin-bottom: 5px;
}

.sejarah-meta {
    font-size: 0.9rem;
    color: #777;
    margin-bottom: 20px;
    border-bottom: 1px dashed #eee;
    padding-bottom: 10px;
}

.badge-priority {
    display: inline-block;
    background-color: #FFD700;
    color: #333;
    padding: 5px 10px;
    border-radius: 4px;
    font-weight: bold;
    margin-top: 10px;
}

.sejarah-main-image {
    margin-bottom: 30px;
    text-align: center;
}

.sejarah-main-image img {
    max-width: 100%;
    height: auto;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.sejarah-content h2 {
    color: #6A1B9A;
    border-left: 5px solid #6A1B9A;
    padding-left: 15px;
    margin-top: 30px;
    margin-bottom: 20px;
}

.sejarah-cerita {
    line-height: 1.7;
    font-size: 1.05rem;
    color: #333;
    text-align: justify;
}

.back-link {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.back-link a {
    color: #4A148C;
    text-decoration: none;
    font-weight: bold;
}

.back-link a:hover {
    text-decoration: underline;
}
</style>
@endpush