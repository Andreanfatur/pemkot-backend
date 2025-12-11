@extends('layouts.app')
{{-- Pastikan data $sejarahs (sudah di-paginate) dikirim dari SejarahController@index --}}
@section('title', 'Daftar Sejarah & Cagar Budaya')

@section('content')

    {{-- Ambil data prioritas (asumsi data pertama jika tidak ada filter) --}}
    @php
        $prioritySejarah = $sejarahs->first();
        // Ambil maksimal 4 item untuk slider
        $sliderItems = $sejarahs->where('prioritas_landing_page', true)->take(4);
        if ($sliderItems->isEmpty()) {
            $sliderItems = $sejarahs->take(4);
        }
    @endphp

    <header class="detail-hero" id="heroSection"
        style="background-image: url('{{ asset('storage/' . $prioritySejarah->gambar ?? 'images/default-hero-sejarah.jpg') }}');">

        <div class="detail-hero-container">
            <div class="detail-hero-content">
                <h3>{{ $prioritySejarah->judul ?? 'Sejarah Kota Kediri' }}</h3>
                <p>
                    {{ Str::limit($prioritySejarah->cerita ?? 'Jelajahi jejak kejayaan masa lalu yang masih hidup hingga kini melalui situs-situs bersejarah yang tersebar di seluruh penjuru kota.', 180) }}
                </p>
                <a href="#main-content" class="cta-button">
                    Jelajahi Lebih Lanjut
                </a>
            </div>

            <div class="hero-slider-wrapper">
                <div class="hero-card-slider" id="heroSlider">
                    
                    @forelse ($sliderItems as $item)
                    <div class="hero-card-item {{ $loop->first ? 'active' : '' }}"
                        data-bg="{{ asset('storage/' . $item->gambar ?? 'images/default-slide.jpg') }}" 
                        data-index="{{ $loop->index }}"
                        data-title="{{ $item->judul }}"
                        data-desc="{{ Str::limit($item->cerita, 100) }}">
                        
                        <img src="{{ asset('storage/' . $item->gambar ?? 'images/default-slide.jpg') }}" alt="{{ $item->judul }}">
                    </div>
                    @empty
                    <div class="hero-card-item active">
                        <img src="https://placehold.co/400x500/A8A8A8/white?text=No+Data" alt="No Data">
                    </div>
                    @endforelse

                </div>
            </div>
        </div>

        <div class="slider-dots" id="sliderDots">
            @foreach ($sliderItems as $item)
                <span class="dot {{ $loop->first ? 'active' : '' }}" data-index="{{ $loop->index }}"></span>
            @endforeach
        </div>
    </header>

    <main class="main-container" id="main-content">

        <h2 class="section-title">Semua Cerita Sejarah</h2>

        <div class="history-grid">

            @forelse ($sejarahs as $sejarah)
            {{-- Kartu diubah menjadi link ke halaman detail show --}}
            <a href="{{ route('sejarah.show', $sejarah->id) }}" class="history-card">
                <div class="history-card-img-wrapper">
                    @if ($sejarah->gambar)
                        <img src="{{ asset('storage/' . $sejarah->gambar) }}" alt="{{ $sejarah->judul }}" class="history-card-img">
                    @else
                        {{-- Placeholder jika gambar null --}}
                        <img src="https://placehold.co/400x500/3498db/white?text={{ urlencode($sejarah->judul) }}" alt="{{ $sejarah->judul }}" class="history-card-img">
                    @endif
                </div>
                <div class="history-card-content">
                    <h4 class="history-card-title">{{ $sejarah->judul }}</h4>
                    {{-- Karena tidak ada kolom 'lokasi' di migration, kita gunakan placeholder atau waktu update --}}
                    <div class="history-card-location">Diperbarui: {{ $sejarah->updated_at->diffForHumans() }}</div>
                </div>
            </a>
            @empty
                <p class="no-data-info">Belum ada data cerita sejarah yang tersedia saat ini.</p>
            @endforelse

        </div>

        {{-- Link Pagination --}}
        <div class="pagination-links">
            {{ $sejarahs->links() }}
        </div>
    </main>

@endsection

@push('scripts')
{{-- Sederhana JavaScript untuk Hero Slider --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById('heroSlider');
        const cards = slider.querySelectorAll('.hero-card-item');
        const heroSection = document.getElementById('heroSection');
        const heroTitle = document.querySelector('.detail-hero-content h3');
        const heroDesc = document.querySelector('.detail-hero-content p');
        const dotsContainer = document.getElementById('sliderDots');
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

        if (cards.length > 0) {
             // Inisialisasi awal
            updateSlider(0);
            
            // Auto slide
            let autoSlide = setInterval(() => {
                let nextIndex = (currentIndex + 1) % cards.length;
                updateSlider(nextIndex);
            }, 5000); // Ganti setiap 5 detik

            // Event listener for dots
            dotsContainer.addEventListener('click', (e) => {
                if (e.target.classList.contains('dot')) {
                    clearInterval(autoSlide); 
                    const index = parseInt(e.target.getAttribute('data-index'));
                    updateSlider(index);
                    // Reset auto slide
                    autoSlide = setInterval(() => {
                        let nextIndex = (currentIndex + 1) % cards.length;
                        updateSlider(nextIndex);
                    }, 5000);
                }
            });
        }
    });
</script>
@endpush