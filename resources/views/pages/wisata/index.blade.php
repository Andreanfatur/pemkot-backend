@extends('layouts.app')
{{-- Pastikan data $wisatas dikirim dari WisataController@index --}}
@section('title', 'Daftar Tempat Wisata')

@section('content')

    {{-- 
        ========================================================
        1. HERO SECTION (ASUMSI MENGGUNAKAN DATA PRIORITAS DARI $wisatas) 
        Saya akan mengambil 4 item pertama dari $wisatas untuk slider/hero
        ========================================================
    --}}
    <header class="wisata-hero" id="heroSection" 
        style="background-image: url('{{ asset('storage/' . $wisatas->first()->gambar ?? 'images/default-hero.jpg') }}');">

        <div class="hero-content-wrapper">

            <div class="hero-text-box" id="heroTextBox">
                <h1 id="heroTitle">{{ $wisatas->first()->nama ?? 'Destinasi Wisata' }}</h1>
                <p id="heroDesc">
                    {{ Str::limit($wisatas->first()->deskripsi ?? 'Jelajahi keindahan alam dan budaya lokal kami.', 180) }}
                </p>
                <a href="#explore" class="explore-btn">
                    Explore Now <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>

            <div class="hero-slider-box">
                <div class="card-slider" id="cardSlider">
                    
                    @foreach ($wisatas->take(4) as $wisata) 
                    {{-- Loop untuk 4 wisata teratas sebagai slide --}}
                    <div class="slide-card {{ $loop->first ? 'active' : '' }}" 
                         data-index="{{ $loop->index }}" 
                         data-title="{{ $wisata->nama }}"
                         data-desc="{{ Str::limit($wisata->deskripsi, 100) }}"
                         data-bg="{{ asset('storage/' . $wisata->gambar) }}">
                        
                        <img src="{{ asset('storage/' . $wisata->gambar ?? 'images/default-card.jpg') }}" alt="{{ $wisata->nama }}">
                        <div class="slide-card-info">{{ $wisata->nama }}</div>
                    </div>
                    @endforeach
                    
                </div>
            </div>
        </div>

        <div class="hero-pagination" id="heroPagination">
            {{-- Dots akan digenerate oleh JS, tapi kita memastikan jumlahnya sesuai data --}}
            @foreach ($wisatas->take(4) as $wisata)
                <span class="dot {{ $loop->first ? 'active' : '' }}" data-index="{{ $loop->index }}"></span>
            @endforeach
        </div>

    </header>

    {{-- SECTION: NEARBY/EXPLORE (Tidak ada perubahan karena ini adalah elemen statis) --}}
    <section class="nearby-section" id="explore">
        <div class="nearby-container">
            {{-- ... Konten statis nearby-header, nearby-filters, nearby-map, nearby-info-grid ... --}}
            <div class="nearby-header">
                <h2>Cari Tempat di sekitarmu</h2>
                <p>Temukan berbagai lokasi penting di Kota Kediri seperti tempat wisata, kuliner, sekolah, universitas, fasilitas kota, rental kendaraan, hingga pondok pesantren. Pilih kategori yang kamu butuhkan dan jelajahi dengan cepat dan mudah.</p>
            </div>

            <div class="nearby-filters">
                <button class="filter-btn active" data-filter="wisata">Wisata</button>
                <button class="filter-btn" data-filter="fasilitas">Fasilitas Kota</button>
                <button class="filter-btn" data-filter="transportasi">Transport & Rental</button>
            </div>

            <div class="nearby-map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d63261.94228965021!2d111.97905342167968!3d-7.82823379999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1swisata%20di%20Kediri!5e0!3m2!1sen!2sid!4v1731295000000!5m2!1sen!2sid"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <div class="nearby-info-grid">
                {{-- ... Item 1, 2, 3 ... --}}
                <div class="nearby-info-item">
                    <div class="info-icon-circle">
                        <span class="material-symbols-outlined">location_on</span>
                    </div>
                    <div class="info-text-wrapper">
                        <h4>Populer didekatmu</h4>
                        <p>Tempat-tempat yang paling sering dikunjungi wisatawan minggu ini. Pastikan Anda tidak melewatkannya.</p>
                    </div>
                </div>

                <div class="nearby-info-item">
                    <div class="info-icon-circle">
                        <span class="material-symbols-outlined">favorite</span>
                    </div>
                    <div class="info-text-wrapper">
                        <h4>Favorite didekatmu</h4>
                        <p>Destinasi dengan rating tertinggi dan ulasan terbaik dari pengunjung yang pernah datang ke sini.</p>
                    </div>
                </div>

                <div class="nearby-info-item">
                    <div class="info-icon-circle">
                        <span class="material-symbols-outlined">groups</span>
                    </div>
                    <div class="info-text-wrapper">
                        <h4>Ramai di dekatmu</h4>
                        <p>Lokasi yang sedang padat pengunjung saat ini. Rasakan keramaian dan keseruannya secara langsung.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
    
    {{-- 
        ========================================================
        2. MAIN CONTENT (GRID SEMUA WISATA)
        Menggunakan data $wisatas dari Controller dengan pagination.
        ========================================================
    --}}
    <main class="main-container" id="main-content">

        <h2 class="section-title">Semua Destinasi Wisata</h2>

        <div class="history-grid">

            @forelse ($wisatas as $wisata)
            
            {{-- 
                MENGGUNAKAN $loop->iteration untuk mendapatkan index increment (1, 2, 3, ...) 
                MENGGUNAKAN $wisata->id untuk link ke halaman show 
            --}}
            <a href="{{ route('wisata.show', $wisata->id) }}" class="history-card" data-index-number="{{ $loop->iteration }}">
                <div class="history-card-img-wrapper">
                    {{-- Ganti placeholder dengan gambar dinamis dari kolom 'gambar' --}}
                    @if ($wisata->gambar)
                        <img src="{{ asset('storage/' . $wisata->gambar) }}" alt="{{ $wisata->nama }}" class="history-card-img">
                    @else
                        {{-- Placeholder jika gambar null --}}
                        <img src="https://placehold.co/400x500/A8A8A8/white?text={{ urlencode($wisata->nama) }}" alt="{{ $wisata->nama }}" class="history-card-img">
                    @endif
                </div>
                <div class="history-card-content">
                    <h4 class="history-card-title">{{ $wisata->nama }}</h4>
                    <div class="history-card-location">{{ $wisata->lokasi }}</div>
                </div>
            </a>

            @empty
                <p class="no-data-info">Data wisata belum tersedia saat ini.</p>
            @endforelse

        </div>
        
        {{-- Link Pagination --}}
        <div class="pagination-links">
            {{ $wisatas->links() }}
        </div>

    </main>
@endsection

@push('scripts')
{{-- 
    Asumsi Anda akan menambahkan script untuk slider di bagian ini. 
    Script ini perlu mereferensikan elemen dengan class dan data-attribute yang sudah kita buat dinamis.
--}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.slide-card');
        const heroSection = document.getElementById('heroSection');
        const heroTitle = document.getElementById('heroTitle');
        const heroDesc = document.getElementById('heroDesc');
        const dotsContainer = document.getElementById('heroPagination');
        let currentIndex = 0;

        function updateSlider(index) {
            // Update Active Card
            cards.forEach(card => card.classList.remove('active'));
            cards[index].classList.add('active');

            // Update Background, Title, and Description
            const bgUrl = cards[index].getAttribute('data-bg');
            const title = cards[index].getAttribute('data-title');
            const desc = cards[index].getAttribute('data-desc');

            heroSection.style.backgroundImage = `url('${bgUrl}')`;
            heroTitle.textContent = title;
            heroDesc.textContent = desc;

            // Update Dots
            const dots = dotsContainer.querySelectorAll('.dot');
            dots.forEach(dot => dot.classList.remove('active'));
            dots[index].classList.add('active');
            
            currentIndex = index;
        }

        // Auto slide
        let autoSlide = setInterval(() => {
            let nextIndex = (currentIndex + 1) % cards.length;
            updateSlider(nextIndex);
        }, 5000); // Ganti setiap 5 detik

        // Event listener for dots (manual navigation)
        dotsContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('dot')) {
                clearInterval(autoSlide); // Hentikan auto-slide saat navigasi manual
                const index = parseInt(e.target.getAttribute('data-index'));
                updateSlider(index);
                // Reset auto slide
                autoSlide = setInterval(() => {
                    let nextIndex = (currentIndex + 1) % cards.length;
                    updateSlider(nextIndex);
                }, 5000);
            }
        });
        
        // Inisialisasi awal
        if (cards.length > 0) {
            updateSlider(0);
        }
    });
</script>
@endpush