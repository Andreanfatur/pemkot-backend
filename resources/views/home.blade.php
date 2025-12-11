@extends('layouts.app')
@section('content')
    <!-- Hero Section -->
    <section class="hero" id="hero-section"
        style="background-image: linear-gradient(rgba(0, 0, 0, 0), rgba(0, 0, 0, 0)), url('{{ asset('image/heronew.png') }}');">
        <div class="hero-content">
            <h1>Selamat Datang di <span>Kota Kediri</span></h1>
            <p>Jelajahi Pesona Sejarah, Budaya, dan Wisata</p>
            <form id="searchForm" method="GET" action="{{ route('search') }}"> 
            <div class="search-box" id="heroSearchBox">
                    <span class="material-symbols-outlined">search</span>
                    <input 
                        type="text" 
                        id="searchInput" 
                        name="query" {{-- Tambahkan name="query" agar nilai dikirimkan --}}
                        placeholder="Cari destinasi, tempat makan, atau budaya..." 
                        autocomplete="off"
                        data-search-url="{{ route('api.search') }}" 
                    >
                    <button type="submit" id="searchButton">Cari</button>
                    
                    {{-- Container Live Search (Tetap ada untuk dropdown) --}}
                    <div id="searchResults" class="search-results-dropdown">
                        {{-- Hasil Live Search di sini --}}
                    </div>
                </div>
            </form>
            </div>
            <div class="hero-cta-group">
                <a href="#" class="cta-btn" id="btn-jelajahi-kota" data-video-id="dQw4w9WgXcQ">Jelajahi Kota</a>
                <a href="#" class="cta-btn" id="btn-cek-layanan" data-video-id="dQw4w9WgXcQ">Cek Layanan</a>
            </div>
        </div>
        <div class="hero-bottom-bar" id="scrollToStory">
            <span class="material-symbols-outlined">keyboard_arrow_up</span>
        </div>
    </section>
  



{{-- Pastikan Anda menautkan file search.js di bagian bawah body --}}



    <!-- Konten utama halaman -->
    <main class="page-content">

        <!-- PENGUMUMAN TIDAK ADA HASIL -->
        <div id="noResultsMessage" class="hidden-section"
            style="padding: 100px 5%; text-align: center; margin: 0 auto; max-width: 800px;">
            <span class="material-symbols-outlined"
                style="font-size: 5rem; color: var(--accent-color); margin-bottom: 15px;">sentiment_dissatisfied</span>
            <h3 style="color: var(--dark-color); font-family: 'Poppins', sans-serif; font-size: 1.8rem;">Maaf, tidak ada
                konten yang cocok.</h3>
            <p style="color: var(--gray); font-size: 1.1rem; margin-top: 10px;">Coba gunakan kata kunci lain (misalnya:
                'kuliner', 'universitas', 'sejarah') atau hapus pencarian Anda.</p>
        </div>

        <section class="section-story" id="story-section">
            <div class="story-container"
                style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://kediripedia.com/wp-content/uploads/2024/03/COLLECTIE_TROPENMUSEUM_Verhoogde_Brantasbrug_te_Kediri_Oost-Java_TMnr_10007564-1.jpg');">
                <div class="story-content animate-on-scroll animate-slide-in-left">
                    <h2>Kediri Bercerita</h2>
                    <h3>Sejarah Kota Kediri</h3>
                    <p>
                        Kerajaan Kediri, juga disebut Panjalu, berpusat di Daha dan kisahnya tertuang dalam kitab
                        Negarakertagama. Pada tahun 1041, Raja Airlangga membagi kerajaannya menjadi dua untuk
                        menghindari
                        perebutan tahta antara kedua puteranya.
                    </p>
                    <a href="{{ url('/sejarah') }}" class="cta-button">
                        Selengkapnya <span class="arrow">➜</span>
                    </a>
                </div>

                <div class="slider-wrapper animate-on-scroll animate-slide-in-right">
                    <button class="slider-arrow" id="prev-slide" aria-label="Slide sebelumnya">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <div id="card-slider" class="card-slider">
                        @if ($sejarahs->get(0))
                        <div class="card-item"
                            data-background={{ asset('storage/' . $sejarahs->get(0)->gambar) }}>
                            <img src="{{ asset('storage/' . $sejarahs->get(0)->gambar) }}"
                                alt="{{ $sejarahs->get(0)->judul}}">
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($sejarahs->get(1))
                        <div class="card-item"
                            data-background={{ asset('storage/' . $sejarahs->get(1)->gambar) }}>
                            <img src="{{ asset('storage/' . $sejarahs->get(1)->gambar) }}"
                                alt="{{ $sejarahs->get(1)->judul}}">
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($sejarahs->get(2))
                        <div class="card-item"
                            data-background={{ asset('storage/' . $sejarahs->get(2)->gambar) }}>
                            <img src="{{ asset('storage/' . $sejarahs->get(2)->gambar) }}"
                                alt="{{ $sejarahs->get(2)->judul}}">
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($sejarahs->get(3))
                        <div class="card-item"
                            data-background={{ asset('storage/' . $sejarahs->get(3)->gambar) }}>
                            <img src="{{ asset('storage/' . $sejarahs->get(3)->gambar) }}"
                                alt="{{ $sejarahs->get(3)->judul}}">
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($sejarahs->get(4))
                        <div class="card-item"
                            data-background={{ asset('storage/' . $sejarahs->get(4)->gambar) }}>
                            <img src="{{ asset('storage/' . $sejarahs->get(4)->gambar) }}"
                                alt="{{ $sejarahs->get(4)->judul}}">
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                    </div>
                    <button class="slider-arrow" id="next-slide" aria-label="Slide berikutnya">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- ==== Section Nearby Places ==== -->
        <section class="section-nearby-places" id="nearby-section">
            <div class="nearby-places-container">
                <div class="nearby-places-header animate-on-scroll animate-slide-up">
                    <h2>Cari tempat di sekitarmu</h2>
                    <p>Temukan berbagai lokasi penting di Kota Kediri seperti tempat wisata, kuliner, sekolah,
                        universitas, fasilitas kota, rental kendaraan, hingga pondok pesantren. Pilih kategori yang kamu
                        butuhkan dan jelajahi dengan cepat dan mudah.</p>
                </div>
                <div class="nearby-places-filters animate-on-scroll animate-slide-up">
                    <button class="filter-btn active" data-filter="wisata">Wisata & Kuliner</button>
                    <button class="filter-btn" data-filter="pendidikan">Pendidikan</button>
                    <button class="filter-btn" data-filter="fasilitas">Fasilitas Kota</button>
                    <button class="filter-btn" data-filter="transportasi">Transportasi & Rental</button>
                </div>
                <!-- ==== Peta Interaktif ==== -->
                <div class="nearby-places-map animate-on-scroll animate-slide-up">
                    <iframe id="nearby-map-iframe"
                        src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d63261.94228965021!2d111.97905342167968!3d-7.82823379999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1swisata%20kuliner%20di%20Kediri!5e0!3m2!1sen!2sid!4v1731295000000!5m2!1sen!2sid"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>

        <section class="section-popular-tours" id="tours-section">
            <div class="popular-tours-container">
                <div class="popular-tours-header animate-on-scroll animate-slide-up">
                    <h2>Tempat Wisata yang Populer</h2>
                    <a href="#" class="btn-more">Selengkapnya</a>
                </div>
                <div class="popular-tours-slider-wrapper animate-on-scroll animate-stagger">
                    <button class="slider-arrow" id="prev-tour-slide" aria-label="Slide sebelumnya">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <div class="popular-tours-grid">
                        @if ($wisatas->get(0))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(0)->gambar) }}" alt="{{ $wisatas->get(0)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(0)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(1))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(1)->gambar) }}" alt="{{ $wisatas->get(1)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(1)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(2))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(2)->gambar) }}" alt="{{ $wisatas->get(2)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(2)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(3))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(3)->gambar) }}" alt="{{ $wisatas->get(3)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(3)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(4))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(4)->gambar) }}" alt="{{ $wisatas->get(4)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(4)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(5))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(5)->gambar) }}" alt="{{ $wisatas->get(5)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(5)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(6))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(6)->gambar) }}" alt="{{ $wisatas->get(6)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(6)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(7))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(7)->gambar) }}" alt="{{ $wisatas->get(7)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(7)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(8))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(8)->gambar) }}" alt="{{ $wisatas->get(8)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(8)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($wisatas->get(9))
                            <div class="tour-card">
                            <img src="{{ asset('storage/' . $wisatas->get(9)->gambar) }}" alt="{{ $wisatas->get(9)->nama }}">
                            <div class="tour-card-title">
                                <h3>{{$wisatas->get(9)->nama}}</h3>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        
                    </div>
                    <button class="slider-arrow" id="next-tour-slide" aria-label="Slide berikutnya">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
            </div>
        </section>

        <section class="section-culinary" id="culinary-section">
            <div class="culinary-container">
                <div class="culinary-header animate-on-scroll animate-slide-up">
                    <h2>Yuk Kulineran Bareng Influencer Kediri</h2>
                    <a href="#" class="btn-more">Selengkapnya</a>
                </div>
                <div class="culinary-content">
                    <div class="culinary-main-card animate-on-scroll animate-slide-in-left">
                        <img src="{{ asset('image/cardkuliner.png') }}" alt="Kuliner Utama">
                    </div>

                    <div class="culinary-slider-wrapper animate-on-scroll animate-slide-in-right animate-stagger">
                        <button class="slider-arrow" id="prev-culinary-slide" aria-label="Slide sebelumnya">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <div class="culinary-slider">
                            @if ($kuliners->get(0))
                            <div class="culinary-card">
                                <img src="{{ asset('storage/' . $kuliners->get(0)->gambar) }}" alt="Kuliner 1">
                                <div class="culinary-card-info">
                                    <div class="card-info-row">
                                        <h4>{{$kuliners->get(0)->nama_restoran}}/h4>
                                        <span class="rating"><span class="material-symbols-outlined">star</span>
                                            4.8</span>
                                    </div>
                                    <div class="card-info-row">
                                        <span class="label">Jam Buka</span>
                                        <span class="value">{{ $kuliners->get(0)->jam_buka }} - {{$kuliners->get(0)->jam_tutup}}</span>
                                    </div>
                                    <span class="menu-list-label">Daftar Menu:</span>
                                    <ul class="menu-list">
                                        @forelse ($kuliners->get(0)->menu as $menu)
                                        <li>{{$menu['nama']}}</li>
                                        @empty
                                            
                                        @endforelse
                                    </ul>
                                    <p class="price">start from <strong>25k idr</strong> per orang</p>
                                </div>
                            </div>
                            @else
                            <div class=""></div>
                            @endif
                            @if ($kuliners->get(1))
                            <div class="culinary-card">
                                <img src="{{ asset('storage/' . $kuliners->get(1)->gambar) }}" alt="Kuliner 1">
                                <div class="culinary-card-info">
                                    <div class="card-info-row">
                                        <h4>{{$kuliners->get(1)->nama_restoran}}/h4>
                                        <span class="rating"><span class="material-symbols-outlined">star</span>
                                            4.8</span>
                                    </div>
                                    <div class="card-info-row">
                                        <span class="label">Jam Buka</span>
                                        <span class="value">{{ $kuliners->get(1)->jam_buka }} - {{$kuliners->get(1)->jam_tutup}}</span>
                                    </div>
                                    <span class="menu-list-label">Daftar Menu:</span>
                                    <ul class="menu-list">
                                        @forelse ($kuliners->get(1)->menu as $menu)
                                        <li>{{$menu['nama']}}</li>
                                        @empty
                                            
                                        @endforelse
                                    </ul>
                                    <p class="price">start from <strong>25k idr</strong> per orang</p>
                                </div>
                            </div>
                            @else
                            <div class=""></div>
                            @endif
                            @if ($kuliners->get(2))
                            <div class="culinary-card">
                                <img src="{{ asset('storage/' . $kuliners->get(2)->gambar) }}" alt="Kuliner 1">
                                <div class="culinary-card-info">
                                    <div class="card-info-row">
                                        <h4>{{$kuliners->get(2)->nama_restoran}}/h4>
                                        <span class="rating"><span class="material-symbols-outlined">star</span>
                                            4.8</span>
                                    </div>
                                    <div class="card-info-row">
                                        <span class="label">Jam Buka</span>
                                        <span class="value">{{ $kuliners->get(2)->jam_buka }} - {{$kuliners->get(2)->jam_tutup}}</span>
                                    </div>
                                    <span class="menu-list-label">Daftar Menu:</span>
                                    <ul class="menu-list">
                                        @forelse ($kuliners->get(2)->menu as $menu)
                                        <li>{{$menu['nama']}}</li>
                                        @empty
                                            
                                        @endforelse
                                    </ul>
                                    <p class="price">start from <strong>25k idr</strong> per orang</p>
                                </div>
                            </div>
                            @else
                            <div class=""></div>
                            @endif
                            @if ($kuliners->get(3))
                            <div class="culinary-card">
                                <img src="{{ asset('storage/' . $kuliners->get(3)->gambar) }}" alt="Kuliner 1">
                                <div class="culinary-card-info">
                                    <div class="card-info-row">
                                        <h4>{{$kuliners->get(3)->nama_restoran}}/h4>
                                        <span class="rating"><span class="material-symbols-outlined">star</span>
                                            4.8</span>
                                    </div>
                                    <div class="card-info-row">
                                        <span class="label">Jam Buka</span>
                                        <span class="value">{{ $kuliners->get(3)->jam_buka }} - {{$kuliners->get(3)->jam_tutup}}</span>
                                    </div>
                                    <span class="menu-list-label">Daftar Menu:</span>
                                    <ul class="menu-list">
                                        @forelse ($kuliners->get(3)->menu as $menu)
                                        <li>{{$menu['nama']}}</li>
                                        @empty
                                            
                                        @endforelse
                                    </ul>
                                    <p class="price">start from <strong>25k idr</strong> per orang</p>
                                </div>
                            </div>
                            @else
                            <div class=""></div>
                            @endif
                            @if ($kuliners->get(4))
                            <div class="culinary-card">
                                <img src="{{ asset('storage/' . $kuliners->get(4)->gambar) }}" alt="Kuliner 1">
                                <div class="culinary-card-info">
                                    <div class="card-info-row">
                                        <h4>{{$kuliners->get(4)->nama_restoran}}/h4>
                                        <span class="rating"><span class="material-symbols-outlined">star</span>
                                            4.8</span>
                                    </div>
                                    <div class="card-info-row">
                                        <span class="label">Jam Buka</span>
                                        <span class="value">{{ $kuliners->get(4)->jam_buka }} - {{$kuliners->get(4)->jam_tutup}}</span>
                                    </div>
                                    <span class="menu-list-label">Daftar Menu:</span>
                                    <ul class="menu-list">
                                        @forelse ($kuliners->get(4)->menu as $menu)
                                        <li>{{$menu['nama']}}</li>
                                        @empty
                                            
                                        @endforelse
                                    </ul>
                                    <p class="price">start from <strong>25k idr</strong> per orang</p>
                                </div>
                            </div>
                            @else
                            <div class=""></div>
                            @endif
                            @if ($kuliners->get(5))
                            <div class="culinary-card">
                                <img src="{{ asset('storage/' . $kuliners->get(5)->gambar) }}" alt="Kuliner 1">
                                <div class="culinary-card-info">
                                    <div class="card-info-row">
                                        <h4>{{$kuliners->get(5)->nama_restoran}}/h4>
                                        <span class="rating"><span class="material-symbols-outlined">star</span>
                                            4.8</span>
                                    </div>
                                    <div class="card-info-row">
                                        <span class="label">Jam Buka</span>
                                        <span class="value">{{ $kuliners->get(5)->jam_buka }} - {{$kuliners->get(5)->jam_tutup}}</span>
                                    </div>
                                    <span class="menu-list-label">Daftar Menu:</span>
                                    <ul class="menu-list">
                                        @forelse ($kuliners->get(5)->menu as $menu)
                                        <li>{{$menu['nama']}}</li>
                                        @empty
                                            
                                        @endforelse
                                    </ul>
                                    <p class="price">start from <strong>25k idr</strong> per orang</p>
                                </div>
                            </div>
                            @else
                            <div class=""></div>
                            @endif

                        </div>
                        <button class="slider-arrow" id="next-culinary-slide" aria-label="Slide berikutnya">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-education" id="education-section">
            <div class="education-container">
                <div class="education-header animate-on-scroll animate-slide-up">
                    <h2>Kediri, Kota Pelajar</h2>
                    <p>Di Kediri, belajar bisa di mana saja — ada kampus keren, sekolah favorit, sampai pondok pesantren
                        terkenal. Kota ini jadi tempat tumbuhnya pelajar dan mahasiswa yang ingin berkembang, baik dalam
                        ilmu, kreativitas, maupun karakter.</p>
                </div>
                <div class="education-filters animate-on-scroll animate-slide-up">
                    <button class="filter-btn active" data-filter="univ">Universitas</button>
                    <button class="filter-btn" data-filter="sd">Sekolah</button>
                    <button class="filter-btn" data-filter="pesantren">Pondok Pesantren</button>
                </div>
                <div class="education-slider-wrapper animate-on-scroll animate-stagger">
                    <div class="education-grid">

                        <!-- Kategori: Universitas -->
                        @if ($perguruan_tinggis->get(0))
                        <div class="education-card" data-category="univ">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $perguruan_tinggis->get(0)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$perguruan_tinggis->get(0)->jenis_lembaga}}</span>
                                <h3>{{$perguruan_tinggis->get(0)->nama}}</h3>
                                <p class="description">{{$perguruan_tinggis->get(0)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($perguruan_tinggis->get(1))
                        <div class="education-card" data-category="univ">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $perguruan_tinggis->get(1)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$perguruan_tinggis->get(1)->jenis_lembaga}}</span>
                                <h3>{{$perguruan_tinggis->get(1)->nama}}</h3>
                                <p class="description">{{$perguruan_tinggis->get(1)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($perguruan_tinggis->get(2))
                        <div class="education-card" data-category="univ">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $perguruan_tinggis->get(2)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$perguruan_tinggis->get(2)->jenis_lembaga}}</span>
                                <h3>{{$perguruan_tinggis->get(2)->nama}}</h3>
                                <p class="description">{{$perguruan_tinggis->get(2)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($perguruan_tinggis->get(3))
                        <div class="education-card" data-category="univ">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $perguruan_tinggis->get(3)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$perguruan_tinggis->get(3)->jenis_lembaga}}</span>
                                <h3>{{$perguruan_tinggis->get(3)->nama}}</h3>
                                <p class="description">{{$perguruan_tinggis->get(3)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        

                        <!-- Kategori: Sekolah Dasar (SD) -->
                         @if ($sekolahs->get(0))
                        <div class="education-card" data-category="sekolah">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $sekolahs->get(0)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$sekolahs->get(0)->jenis_lembaga}}</span>
                                <h3>{{$sekolahs->get(0)->nama}}</h3>
                                <p class="description">{{$sekolahs->get(0)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($sekolahs->get(1))
                        <div class="education-card" data-category="sekolah">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $sekolahs->get(1)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$sekolahs->get(1)->jenis_lembaga}}</span>
                                <h3>{{$sekolahs->get(1)->nama}}</h3>
                                <p class="description">{{$sekolahs->get(1)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($sekolahs->get(2))
                        <div class="education-card" data-category="sekolah">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $sekolahs->get(2)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$sekolahs->get(2)->jenis_lembaga}}</span>
                                <h3>{{$sekolahs->get(2)->nama}}</h3>
                                <p class="description">{{$sekolahs->get(2)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($sekolahs->get(3))
                        <div class="education-card" data-category="sekolah">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $sekolahs->get(3)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$sekolahs->get(3)->jenis_lembaga}}</span>
                                <h3>{{$sekolahs->get(3)->nama}}</h3>
                                <p class="description">{{$sekolahs->get(3)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif

                        <!-- Kategori: Pondok Pesantren -->
                         @if ($pesantrens->get(0))
                        <div class="education-card" data-category="pesantren">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $pesantrens->get(0)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$pesantrens->get(0)->jenis_lembaga}}</span>
                                <h3>{{$pesantrens->get(0)->nama}}</h3>
                                <p class="description">{{$pesantrens->get(0)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($pesantrens->get(1))
                        <div class="education-card" data-category="univ">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $pesantrens->get(1)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$pesantrens->get(1)->jenis_lembaga}}</span>
                                <h3>{{$pesantrens->get(1)->nama}}</h3>
                                <p class="description">{{$pesantrens->get(1)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($pesantrens->get(2))
                        <div class="education-card" data-category="univ">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $pesantrens->get(2)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$pesantrens->get(2)->jenis_lembaga}}</span>
                                <h3>{{$pesantrens->get(2)->nama}}</h3>
                                <p class="description">{{$pesantrens->get(2)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                         @if ($pesantrens->get(3))
                        <div class="education-card" data-category="univ">
                            <div class="education-card-image-wrapper">
                                <img src="{{ asset('storage/' . $pesantrens->get(3)->gambar) }}"
                                    alt="Universitas Dian Nuswantoro">
                            </div>
                            <div class="education-card-info">
                                <span class="type">{{$pesantrens->get(3)->jenis_lembaga}}</span>
                                <h3>{{$pesantrens->get(3)->nama}}</h3>
                                <p class="description">{{$pesantrens->get(3)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif

                    </div>
                </div>
            </div>
        </section>

        <!-- ==== Section Agenda (Baru) ==== -->
        <section class="section-agenda" id="agenda-section">
            <div class="agenda-container"
                style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://live.staticflickr.com/65535/54928693191_2360361fea.jpg');">

                <div class="agenda-content animate-on-scroll animate-slide-in-left">
                    <div class="agenda-title-block">
                        <div class="agenda-title-text">
                            <span class="title-up">Upcoming</span>
                            <span class="title-down">Agenda</span>
                        </div>
                    </div>

                    <h3>Agenda yang akan datang di Kota Kediri</h3>
                    <p>
                        Nantikan Setiap Keseruan yang akan datang di Kota Kediri
                    </p>
                    <!-- Card Preview Kiri -->
                    @if ($events->get(0))
                    <div class="agenda-preview-card">
                        <img src="{{ asset('storage/' . $events->get(0)->gambar) }}"
                            alt="Agenda Highlight">
                        <div class="agenda-preview-card-info">
                            <h4>{{$events->get(0)->judul}}</h4>
                        </div>
                    </div>
                    @else
                    <div class=""></div>
                    @endif
                </div>

                <div class="agenda-list-wrapper animate-on-scroll animate-slide-in-right animate-stagger">
                    <button class="agenda-scroll-arrow" id="agenda-scroll-up" aria-label="Scroll ke atas">
                        <span class="material-symbols-outlined">keyboard_arrow_up</span>
                    </button>

                    <div class="agenda-list-scroller" id="agenda-list-scroller">
                        @if ($events->get(0))
                        <div class="agenda-list-item active"
                            data-image="{{ asset('storage/' . $events->get(0)->gambar) }}">
                            <div class="agenda-date">
                                <span class="month">{{$events->get(0)->tanggal->format('F')}}</span>
                                <span class="day">{{$events->get(0)->tanggal->format('d')}}<span>
                            </div>
                            <div class="agenda-item-info">
                                <h4>{{$events->get(0)->judul}}</h4>
                                <p>{{$events->get(0)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($events->get(1))
                        <div class="agenda-list-item"
                            data-image="{{ asset('storage/' . $events->get(1)->gambar) }}">
                            <div class="agenda-date">
                                <span class="month">{{$events->get(1)->tanggal->format('F')}}</span>
                                <span class="day">{{$events->get(1)->tanggal->format('d')}}<span>
                            </div>
                            <div class="agenda-item-info">
                                <h4>{{$events->get(1)->judul}}</h4>
                                <p>{{$events->get(1)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($events->get(2))
                        <div class="agenda-list-item"
                            data-image="{{ asset('storage/' . $events->get(2)->gambar) }}">
                            <div class="agenda-date">
                                <span class="month">{{$events->get(2)->tanggal->format('F')}}</span>
                                <span class="day">{{$events->get(2)->tanggal->format('d')}}<span>
                            </div>
                            <div class="agenda-item-info">
                                <h4>{{$events->get(2)->judul}}</h4>
                                <p>{{$events->get(2)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($events->get(3))
                        <div class="agenda-list-item"
                            data-image="{{ asset('storage/' . $events->get(3)->gambar) }}">
                            <div class="agenda-date">
                                <span class="month">{{$events->get(3)->tanggal->format('F')}}</span>
                                <span class="day">{{$events->get(3)->tanggal->format('d')}}<span>
                            </div>
                            <div class="agenda-item-info">
                                <h4>{{$events->get(3)->judul}}</h4>
                                <p>{{$events->get(3)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($events->get(4))
                        <div class="agenda-list-item"
                            data-image="{{ asset('storage/' . $events->get(4)->gambar) }}">
                            <div class="agenda-date">
                                <span class="month">{{$events->get(4)->tanggal->format('F')}}</span>
                                <span class="day">{{$events->get(4)->tanggal->format('d')}}<span>
                            </div>
                            <div class="agenda-item-info">
                                <h4>{{$events->get(4)->judul}}</h4>
                                <p>{{$events->get(4)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        @if ($events->get(5))
                        <div class="agenda-list-item"
                            data-image="{{ asset('storage/' . $events->get(5)->gambar) }}">
                            <div class="agenda-date">
                                <span class="month">{{$events->get(5)->tanggal->format('F')}}</span>
                                <span class="day">{{$events->get(5)->tanggal->format('d')}}<span>
                            </div>
                            <div class="agenda-item-info">
                                <h4>{{$events->get(5)->judul}}</h4>
                                <p>{{$events->get(5)->deskripsi}}</p>
                            </div>
                        </div>
                        @else
                        <div class=""></div>
                        @endif
                        
                    </div>

                    <button class="agenda-scroll-arrow" id="agenda-scroll-down" aria-label="Scroll ke bawah">
                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                    </button>
                </div>

            </div>
        </section>
        <!-- ==== Section Gallery (Baru) ==== -->
        <section class="section-gallery" id="gallery-section">
            <div class="gallery-container">
                <div class="gallery-header animate-on-scroll animate-slide-up">
                    <h2>Galeri Pariwisata & Blog Wisata</h2>
                </div>
                <div class="gallery-content">
                    <div class="gallery-blog-card animate-on-scroll animate-slide-in-left">
                        <img src="{{ asset('image/gunungklotok.png') }}" alt="Blog Image">
                        <div class="gallery-blog-info">
                            <div class="blog-date">10 NOVEMBER 2025</div>
                            <h3>Menjelajahi Keindahan Tersembunyi di Air Terjun Dolo</h3>
                            <p>
                                Temukan pesona Air Terjun Dolo yang menawan, surga tersembunyi di lereng Gunung Wilis
                                yang
                                menawarkan kesegaran dan pemandangan...
                            </p>
                            <a href="#" class="blog-read-more">
                                Baca Selengkapnya <span class="arrow">➜</span>
                            </a>
                        </div>
                    </div>

                    <div class="gallery-video-card animate-on-scroll animate-slide-in-right">
                        <div class="video-responsive-wrapper">
                            <iframe id="gallery-youtube-video" src="https://www.youtube.com/embed/Zj6euNbvb5I"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                    <div class="gallery-full-card animate-on-scroll animate-slide-up"
                        style="background-image: url('https://placehold.co/1200x800/1E90FF/FFFFFF?text=Simpang+Lima+Gumul+Malam');">
                        <div class="gallery-full-content">
                            <h3>Video Terbaru: Pesona Malam Hari Kota Kediri</h3>
                            <p>Lihat bagaimana ikon Kota Kediri ini bersinar di malam hari.</p>
                            <div class="gallery-full-tags">
                                <a href="#" class="gallery-tag">Google</a>
                                <a href="#" class="gallery-tag">Trending</a>
                                <a href="#" class="gallery-tag">Baru</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection