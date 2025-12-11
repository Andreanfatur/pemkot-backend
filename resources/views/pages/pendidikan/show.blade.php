@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- Tombol Kembali --}}
        <a href="{{ route('pages.pendidikan.index') }}" class="back-link">&larr; Kembali ke Daftar</a>

        <div class="detail-card">
            <div class="detail-header">
                <h2>{{ $lembagaPendidikan->nama }}</h2>
                
                {{-- Akreditasi (Menggunakan value untuk Class CSS, dan getLabel() untuk tampilan) --}}
                @php
                    // Mengambil nilai string mentah untuk Class CSS
                    $akreditasiValue = $lembagaPendidikan->akreditasi instanceof \BackedEnum ? $lembagaPendidikan->akreditasi->value : $lembagaPendidikan->akreditasi;
                    // Mengambil label untuk tampilan
                    $akreditasiLabel = $lembagaPendidikan->akreditasi instanceof \BackedEnum ? $lembagaPendidikan->akreditasi->getLabel() : strtoupper($lembagaPendidikan->akreditasi);
                    $akreditasiClass = strtolower(str_replace(' ', '_', $akreditasiValue));
                @endphp
                <span class="akreditasi-badge badge-{{ $akreditasiClass }}">
                    {{ $akreditasiLabel }}
                </span>
            </div>

            {{-- Bagian Gambar --}}
            <div class="detail-image @unless($lembagaPendidikan->gambar) placeholder @endunless">
                @if ($lembagaPendidikan->gambar)
                    {{-- Asumsi file disimpan di storage/app/public dan diakses via asset('storage/...') --}}
                    <img src="{{ asset('storage/' . $lembagaPendidikan->gambar) }}" alt="Gambar {{ $lembagaPendidikan->nama }}">
                @else
                    <span>[Tidak Ada Gambar Lembaga]</span>
                @endif
            </div>

            {{-- Detail Info --}}
            <div class="detail-info">
                {{-- Jenis Lembaga (Menggunakan getLabel() untuk tampilan yang bersih) --}}
                @php
                    $jenisLembagaLabel = $lembagaPendidikan->jenis_lembaga instanceof \BackedEnum 
                        ? $lembagaPendidikan->jenis_lembaga->getLabel() 
                        : ucwords(str_replace('_', ' ', $lembagaPendidikan->jenis_lembaga));
                @endphp
                <div class="info-label">Jenis Lembaga</div>
                <div class="info-value">{{ $jenisLembagaLabel }}</div>

                <div class="info-label">Status Prioritas</div>

                <div class="info-label">Akreditasi Resmi</div>
                <div class="info-value">{{ $akreditasiLabel }}</div>
            </div>

            {{-- Deskripsi --}}
            <div class="description-section">
                <h3>Deskripsi Lembaga</h3>
                <p>
                    {{ $lembagaPendidikan->deskripsi ?: 'Tidak ada deskripsi yang tersedia untuk lembaga pendidikan ini.' }}
                </p>
            </div>
        </div>
        
        <a href="{{ route('pages.pendidikan.index') }}" class="back-link">&larr; Kembali ke Daftar</a>
    </div>
@endsection