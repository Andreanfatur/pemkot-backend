@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Daftar Lembaga Pendidikan</h1>

        <div class="pendidikan-grid">
            @forelse ($lembagaPendidikans as $lembaga)
                <div class="lembaga-card">
                    {{-- Bagian Gambar --}}
                    <div class="card-image @unless($lembaga->gambar) placeholder @endunless">
                        @if ($lembaga->gambar)
                            {{-- Asumsi file disimpan di storage/app/public dan diakses via asset('storage/...') --}}
                            <img src="{{ asset('storage/' . $lembaga->gambar) }}" alt="Gambar {{ $lembaga->nama }}">
                        @else
                            <span>[Tidak Ada Gambar]</span>
                        @endif
                    </div>
                    
                    <div class="card-content">
                        <h2>{{ $lembaga->nama }}</h2>
                        
                        {{-- Jenis Lembaga (Menggunakan getLabel() untuk tampilan yang bersih) --}}
                        @php
                            // Mengambil label jika objek adalah Enum, atau memformat string biasa jika tidak di-cast
                            $jenisLembagaLabel = $lembaga->jenis_lembaga instanceof \BackedEnum 
                                ? $lembaga->jenis_lembaga->getLabel() 
                                : ucwords(str_replace('_', ' ', $lembaga->jenis_lembaga));
                        @endphp
                        <p><strong>Jenis:</strong> {{ $jenisLembagaLabel }}</p>
                        
                        {{-- Prioritas --}}
                        <div class="prioritas-badges">
                            @if ($lembaga->prioritas_universitas) <span>Prioritas Universitas</span> @endif
                            @if ($lembaga->prioritas_sekolah) <span>Prioritas Sekolah</span> @endif
                            @if ($lembaga->prioritas_pondok) <span>Prioritas Pondok</span> @endif
                        </div>

                        {{-- Akreditasi (Menggunakan value untuk Class CSS, dan getLabel() untuk tampilan) --}}
                        @php
                            // Mengambil nilai string mentah untuk Class CSS
                            $akreditasiValue = $lembaga->akreditasi instanceof \BackedEnum ? $lembaga->akreditasi->value : $lembaga->akreditasi;
                            // Mengambil label untuk tampilan
                            $akreditasiLabel = $lembaga->akreditasi instanceof \BackedEnum ? $lembaga->akreditasi->getLabel() : strtoupper($lembaga->akreditasi);
                            
                            // Menghasilkan class CSS (misal: 'A' -> 'a', 'belum_terakreditasi' tetap)
                            $akreditasiClass = strtolower(str_replace(' ', '_', $akreditasiValue));
                        @endphp
                        <span class="akreditasi-badge badge-{{ $akreditasiClass }}">
                            {{ $akreditasiLabel }}
                        </span>

                        {{-- Link ke halaman detail --}}
                        <a href="{{ route('pages.pendidikan.show', $lembaga->id) }}" class="card-link">Lihat Detail</a>
                    </div>
                </div>
            @empty
                <p class="text-center">Tidak ada data lembaga pendidikan ditemukan.</p>
            @endforelse
        </div>
    </div>
@endsection