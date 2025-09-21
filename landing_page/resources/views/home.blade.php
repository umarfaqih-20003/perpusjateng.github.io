<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Provinsi Jawa Tengah</title>
    <link rel="icon" href="{{ asset('storage/identitas/logo-jateng.png') }}" type="image/png">
    <!-- CSS Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Fontisto CDN -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-brands/css/uicons-brands.css">
</head>
<body>
    {{-- ==== HEADER ==== --}}
    <div class="header">
        <a href="{{ url('/') }}">
            <img src="{{ asset('storage/identitas/logo-jateng.png') }}" alt="Logo Jawa Tengah">
        </a>
        <h1>Selamat Datang di Portal Resmi</h1>
        <h2>PERPUSDA JATENG</h2>
        <h3>Dinas Kearsipan Dan Perpustakaan Provinsi Jawa Tengah</h3>
        <div class="search-box">
            <img src="{{ asset('storage/identitas/search.png') }}" alt="Cari" class="search-icon">
            <input type="text" placeholder="Cari...">
        </div>
    </div>

    {{-- ==== MAIN MENU ==== --}}
    <nav class="main-menu">
    <ul>
        @foreach ($menu as $item)
            <li>
                <a href="{{ $item['url'] }}">
                    @if (!empty($item['icon']))
                        <i class="fas {{ $item['icon'] }}"></i>
                    @endif
                    {{ $item['title'] }}
                    @if (!empty($item['submenu']))
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    @endif
                </a>
                @if (!empty($item['submenu']))
                    <ul class="dropdown">
                        @foreach ($item['submenu'] as $sub)
                            <li><a href="{{ $sub['url'] }}">{{ $sub['title'] }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
    </nav>

    {{-- ==== BANNER ==== --}}
    <div class="banner">
        <div class="swiper banner-swiper">
            <div class="swiper-wrapper">
                @foreach ($banners as $banner)
                    <div class="swiper-slide">
                        <div class="banner-image" style="background-image: url('{{ asset('storage/banner/' . $banner->img) }}'); background-size: cover; background-position: center; color: white;">
                        <div class="banner-content">
                            <h2>{{ $banner->desc }}</h2>
                        </div>
                        </div>
                    </div>
                @endforeach
            </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    {{-- ==== LINK TERKAIT ==== --}}
    <div class="links-section">
        <div class="section-title">
            <div class="line"></div>
            <h2>LINK <strong>TERKAIT</strong></h2>
            <div class="line"></div>
        </div>
        <div class="cards">
            @foreach ($links as $link)
                <div class="card">
                    <a href="{{ $link->tautan }}">
                        <div class="card-title">{{ $link->title }}</div>
                        <div class="card-img"><img src="{{ asset('storage/link-terkait/' . $link->img) }}" alt="{{ $link->title }}"></div>
                        <div class="card-desc">{{ $link->desc }}</div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ==== BERITA TERBARU ==== --}}
    <div class="news-section">
        <div class="section-title">
            <div class="line"></div>
            <h2>BERITA <strong>TERBARU</strong></h2>
            <div class="line"></div>
        </div>
        <div class="swiper agenda-swiper">
            <div class="swiper-wrapper">
                @foreach ($berita as $news)
                    <div class="swiper-slide">
                        <div class="news-card" style="background-image: url('{{ asset('storage/berita/' . $news->img) }}'); background-size: cover; background-position: center; color: white;">
                            <img src="{{ asset('storage/berita/' . $news->img) }}" alt="Gambar Berita " style="opacity: 0">
                            <div class="news-content">
                                <h3 class="title-ellipsis"><a href="{{ $news->tautan }}"><strong>{{ $news->title }}</strong></a></h3>
                                    <div class="news-date">
                                        <p><i class="fi fi-rr-calendar-day"></i>{{ $news->tanggal }}</p>
                                    </div> 
                                <a href="{{ $news->tautan }}">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-pagination"></div>
        </div>
        <a href="https://perpus.jatengprov.go.id/berita" class="lihat-semua">LIHAT SEMUA BERITA</a>
    </div>

    {{-- ==== PENGUMUMAN ==== --}}
    <div class="announcement-section">
        <div class="section-title">
            <div class="line"></div>
            <h2>PENGUMUMAN</h2>
            <div class="line"></div>
        </div>
        <div class="swiper agenda-swiper">
            <div class="swiper-wrapper">
                @foreach ($pengumuman as $announcement)
                    <div class="swiper-slide">
                        <div class="news-card" style="background-image: url('{{ asset('storage/pengumuman/' . $announcement->img) }}'); background-size: cover; background-position: center; color: white;">
                            <img src="{{ asset('storage/pengumuman/' . $announcement->img) }}" alt="Gambar Pengumuman" style="opacity: 0">
                            <div class="news-content">
                                <h3 class="title-ellipsis"><a href="{{ $announcement->tautan }}"><strong>{{ $announcement->title }}</strong></a></h3>
                                    <div class="news-date">
                                        <p><i class="fi fi-rr-calendar-day"></i>{{ $announcement->tanggal }}</p>
                                    </div> 
                                <a href="{{ $announcement->tautan }}">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    {{-- ==== AGENDA KEGIATAN ==== --}}
    <div class="agenda-section">
        <div class="section-title">
            <div class="line"></div>
            <h2>AGENDA <strong>KEGIATAN</strong></h2>
            <div class="line"></div>
        </div>
        <div class="swiper agenda-swiper">
            <div class="swiper-wrapper">
                @foreach ($agenda as $activity)
                    <div class="swiper-slide">
                        <div class="news-card" style="background-image: url('{{ asset('storage/agenda/' . $activity->img) }}'); background-size: cover; background-position: center; color: white;">
                            <img src="{{ asset('storage/agenda/' . $activity->img) }}" alt="Gambar Agenda" style="opacity: 0">
                            <div class="news-content">
                                <h3 class="title-ellipsis"><a href="{{ $activity->tautan }}"><strong>{{ $activity->title }}</strong></a></h3>
                                    <div class="news-date">
                                        <div class="card-desc"><i class="fi fi-rr-calendar-day"></i> {{ $activity->tanggal }}</div>
                                        <div class="card-desc"><i class="fi fi-rr-clock-five"></i> {{ $activity->waktu }}</div>
                                    </div> 
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    {{-- ==== WISATA JATENG ==== --}}
    <div class="tourism-section">
        <div class="section-title">
            <div class="line"></div>
            <h2>WISATA <strong>JATENG</strong></h2>
            <div class="line"></div>
        </div>
        <div class="swiper agenda-swiper">
            <div class="swiper-wrapper">
                @foreach ($wisata as $destination)
                    <div class="swiper-slide">
                        <div class="news-card" style="background-image: url('{{ asset('storage/wisata/' . $destination->img) }}'); background-size: cover; background-position: center; color: white;">
                            <img src="{{ asset('storage/wisata/' . $destination->img) }}" alt="Gambar Wisata" style="opacity: 0">
                            <div class="news-content">
                                <h3 class="title-ellipsis"><a href="{{ $destination->tautan }}"><strong>{{ $destination->title }}</strong></a></h3>
                                <a href="{{ $destination->tautan }}">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    {{-- ==== KULINER JATENG ==== --}}
    <div class="culinary-section">
        <div class="section-title">
            <div class="line"></div>
            <h2>KULINER <strong>JATENG</strong></h2>
            <div class="line"></div>
        </div>
        <div class="swiper agenda-swiper">
            <div class="swiper-wrapper">
                @foreach ($kuliner as $culinary)
                    <div class="swiper-slide">
                        <div class="news-card" style="background-image: url('{{ asset('storage/kuliner/' . $culinary->img) }}'); background-size: cover; background-position: center; color: white;">
                            <img src="{{ asset('storage/kuliner/' . $culinary->img) }}" alt="Gambar Kuliner" style="opacity: 0">
                            <div class="news-content">
                                <h3 class="title-ellipsis"><a href="{{ $culinary->tautan }}"><strong>{{ $culinary->title }}</strong></a></h3>
                                <a href="{{ $culinary->tautan }}">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    {{-- ==== GALERI VIDEO ==== --}}
    <div class="video-gallery-section">
        <div class="section-title">
            <div class="line"></div>
            <h2>GALERI <strong>VIDEO</strong></h2>
            <div class="line"></div>
        </div>
        <div class="swiper agenda-swiper">
            <div class="swiper-wrapper">
                @foreach ($videos as $video)
                    <div class="swiper-slide">
                        <div class="card">
                            <div class="card-title">{{ $video->title }}</div>
                            <iframe src="{{ $video->link_yt }}" title="{{ $video->title }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            <div class="card-desc">{{ $video->desc }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
        <a href="http://www.youtube.com/@perpusprovjateng3026" class="lihat-semua">LIHAT SEMUA VIDEO</a>
    </div>

    {{-- ==== POLLING ==== --}}
    <div class="polling-section">
        <div class="section-title">
            <div class="line"></div>
            <h2>JAJAK <strong>PENDAPAT</strong></h2>
            <div class="line"></div>
        </div>
    </div>

    {{-- ==== FOOTER ==== --}}
    <div class="footer">
        <h2>TENTANG <strong>KAMI</strong></h2>
        <div class="footer-columns">
            <!-- Kolom Lokasi -->
            <div class="footer-column">
                <div class="lokasi">
                    <h3>Lokasi</h3>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d10725.791465419792!2d110.42273708942494!3d-7.0054966565051355!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b626bcac435%3A0xc5ce4e5fed879ac9!2sPerpustakaan%20Provinsi%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1646235099317!5m2!1sid!2sid" width="300" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    <li>Nomor Pokok Perpustakaan: 3374073F1015328</li>
                    <li><i class="fi fi-rr-city"></i> Jl. Sriwijaya No.29a, RW.2, Kel. Tegalsari, Kec. Candisari, Kota Semarang, Jawa Tengah 50614</li>
                    <li><i class="fi fi-brands-whatsapp"></i> <a href="https://wa.me/6285229028592">085229028592</a></li>
                    <li><i class="fi fi-rr-fax"></i> 024-8440479</li>
                </div>
            </div>
            <!-- Kolom Kontak -->
            <div class="footer-column">
                <div class="kontak">
                    <h3>Kontak</h3>
                    <ul class="kontak-list">
                        <li><i class="fi fi-rr-phone-call"></i> <a href="https://wa.me/message/7VN3V4EQU7E5D1">085229028592</a></li>
                        <li><i class="fi fi-rr-envelope"></i> <a href="mailto:perpusprovjateng@gmail.com">perpusprovjateng@gmail.com</a></li>
                        <li><i class="fi fi-rr-envelope"></i> <a href="mailto:ppid@perpus.jatengprov.go.id">ppid@perpus.jatengprov.go.id</a></li>
                        <li><img src="{{ asset('storage/footer/site-alt.png') }}" alt="Icon Website"> <a href="https://perpus.jatengprov.go.id/">perpus.jatengprov.go.id</a></li> <!-- BELUM BISA MUNCUL ICONNYA -->
                        <li><i class="fi fi-brands-instagram"></i> <a href="https://instagram.com/perpustakaanprovjateng">@perpustakaanprovjateng</a></li>
                        <li><i class="fi fi-brands-facebook"></i> <a href="https://www.facebook.com/profile.php?id=100081621507912">Perpus Provjateng</a></li>
                        <li><img src="{{ asset('storage/footer/twitter-alt-circle.png') }}" alt="Icon Website"> <a href="https://x.com/perpusProvinsi">@perpusProvinsi</a></li> <!-- BELUM BISA MUNCUL ICONNYA -->
                        <li><i class="fi fi-brands-youtube"></i> <a href="https://www.youtube.com/@perpusprovjateng3026">Perpusprovjateng</a></li>
                        <li><i class="fi fi-brands-tik-tok"></i> <a href="https://www.tiktok.com/@perpusprovjateng">@perpusprovjateng</a></li>
                        <li><img src="{{ asset('storage/footer/link-alt.png') }}" alt="Icon Website"> <a href="https://linktr.ee/PerpusProvJateng">linktr.ee/PerpusProvJateng</a></li> <!-- BELUM BISA MUNCUL ICONNYA -->
                        <li><i class="fi fi-brands-telegram"></i> <a href="https://t.me/perpusprovjateng">t.me/perpusprovjateng</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; <?php echo date('Y'); ?> Tim Otomasi Dinas Kearsipan Dan Perpustakaan Provinsi Jawa Tengah. All Rights Reserved.</p>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const bannerswiper = new Swiper('.banner-swiper', {
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            speed: 2000,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });

        const swiper = new Swiper('.agenda-swiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            speed: 1000,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                },
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
                1280: {
                    slidesPerView: 4,
                },
            }
        });
    </script>
</body>
</html>