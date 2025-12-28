@extends('layouts.main')

@section('content')

{{-- HERO --}}
<section class="tk-hero d-flex align-items-center bg-primary text-white py-5" style="margin-top:90px">
    <div class="container text-center py-5">
        <div class="bg-white d-inline-block p-4 rounded shadow-sm mb-4">
            <h1 class="display-6 fw-bold text-dark mb-0">
                TENTANG KADIN <span class="text-primary">KABUPATEN BENGKALIS</span>
            </h1>
        </div>
        <p class="lead opacity-75">Kamar Dagang dan Industri Kabupaten Bengkalis</p>
    </div>
</section>

{{-- KENAPA KADIN --}}
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4 border-start border-warning border-4 ps-3 d-inline-block">
            KENAPA HARUS KADIN ?
        </h2>
        <p class="text-muted lead mb-4">
            Berdasarkan Undang-Undang Nomor 1 Tahun 1987, KADIN adalah wadah
            resmi dunia usaha Indonesia yang berperan sebagai mitra strategis pemerintah.
        </p>
        <button class="btn btn-primary fw-bold px-4">Lihat Lebih Banyak</button>
    </div>
</section>

{{-- PROFIL --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4 text-center mb-4">
                <img src="{{ asset('assets/images/logo.png') }}" height="160" class="mb-3">
                <h6 class="fw-bold text-primary">KADIN KABUPATEN BENGKALIS</h6>
            </div>

            <div class="col-lg-8">
                <h3 class="fw-bold">Sekilas Tentang KADIN Kabupaten Bengkalis</h3>
                <p class="text-muted small">GLANCE RIAU CHAMBER OF COMMERCE AND INDUSTRY</p>
                <p class="text-muted">
                    KADIN Provinsi Riau merupakan bagian dari KADIN Indonesia
                    yang berperan aktif dalam pembangunan ekonomi daerah
                    dan fasilitasi dunia usaha.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- VISI MISI --}}
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h3 class="fw-bold text-warning">Visi Kami</h3>
        <p class="mb-5">
            Menjadi organisasi dunia usaha yang kuat, mandiri dan berdaya saing.
        </p>

        <h3 class="fw-bold text-warning mb-4">Misi Kami</h3>
        <ul class="list-unstyled text-start mx-auto" style="max-width:800px">
            <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Memperkuat struktur organisasi</li>
            <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Meningkatkan kualitas anggota</li>
            <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Menjadi mitra strategis pemerintah</li>
        </ul>
    </div>
</section>

{{-- KETUA UMUM MASA KE MASA --}}
<section class="py-5 bg-white">
    <div class="container text-center">
        <h4 class="fw-bold mb-2">Ketua Umum KADIN KABUPATEN BENGKALIS dari Masa ke Masa</h4>
        <div class="mx-auto mb-5" style="width: 80px; height: 3px; background-color: #ffc107;"></div>
        
        <div class="row justify-content-center">
            <div class="col-6 col-md-2 mb-4">
                <div class="bg-light rounded py-4 shadow-sm border-bottom border-warning border-3">
                    <p class="fw-bold mb-0">01</p>
                </div>
            </div>
            <div class="col-6 col-md-2 mb-4">
                <div class="bg-light rounded py-4 shadow-sm border-bottom border-warning border-3">
                    <p class="fw-bold mb-0">02</p>
                </div>
            </div>
            <div class="col-6 col-md-2 mb-4">
                <div class="bg-light rounded py-4 shadow-sm border-bottom border-warning border-3">
                    <p class="fw-bold mb-0">03</p>
                </div>
            </div>
            <div class="col-6 col-md-2 mb-4">
                <div class="bg-light rounded py-4 shadow-sm border-bottom border-warning border-3">
                    <p class="fw-bold mb-0">04</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KADIN KABUPATEN/KOTA SLIDER --}}
<section class="py-5 border-top">
    <div class="container text-center">
        <h5 class="fw-bold mb-2">KADIN Kabupaten / Kota Se Provinsi Riau</h5>
        <div class="mx-auto mb-4" style="width: 60px; height: 3px; background-color: #ffc107;"></div>

        <div class="swiper kadin-slider py-3">
            <div class="swiper-wrapper align-items-center">
                <div class="swiper-slide px-2"><small class="text-uppercase fw-bold text-muted">Kadin Kabupaten Kampar</small></div>
                <div class="swiper-slide px-2"><small class="text-uppercase fw-bold text-muted">Kadin Kabupaten Rokan Hulu</small></div>
                <div class="swiper-slide px-2"><small class="text-uppercase fw-bold text-muted">Kadin Kabupaten Rokan Hilir</small></div>
                <div class="swiper-slide px-2"><small class="text-uppercase fw-bold text-muted">Kadin Kabupaten Siak</small></div>
                <div class="swiper-slide px-2"><small class="text-uppercase fw-bold text-muted">Kadin Kabupaten Pelalawan</small></div>
                <div class="swiper-slide px-2"><small class="text-uppercase fw-bold text-muted">Kadin Kota Pekanbaru</small></div>
                <div class="swiper-slide px-2"><small class="text-uppercase fw-bold text-muted">Kadin Kota Dumai</small></div>
            </div>
            <div class="swiper-button-next text-dark" style="transform: scale(0.5);"></div>
            <div class="swiper-button-prev text-dark" style="transform: scale(0.5);"></div>
        </div>
    </div>
</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const swiper = new Swiper('.kadin-slider', {
            slidesPerView: 2,
            spaceBetween: 10,
            loop: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                768: { slidesPerView: 3 },
                1024: { slidesPerView: 4 }
            }
        });
    });
</script>
@endsection