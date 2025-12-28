@extends('layouts.main')

@section('content')
<style>
    /* Hero Section dengan Background Foto */
    .hero-forum {
        position: relative;
        height: 400px;
        background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('assets/images/bg3.jpeg') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Kartu Judul Melayang */
    .floating-card-forum {
        position: absolute;
        bottom: -50px;
        background: white;
        width: 90%;
        max-width: 800px;
        padding: 40px 20px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        text-align: center;
        z-index: 10;
    }

    .floating-card-forum h1 {
        color: #011031;
        font-weight: 800;
        font-size: 2rem;
        margin: 0;
        text-transform: uppercase;
    }

    /* Konten Utama */
    .content-forum {
        margin-top: 100px;
        padding-bottom: 60px;
    }

    .forum-intro {
        text-align: center;
        max-width: 800px;
        margin: 0 auto 50px auto;
        color: #333;
        line-height: 1.8;
    }

    /* Card Fitur Forum */
    .forum-feature-card {
        background: #f8f9fa;
        border-left: 5px solid #011031;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 0 8px 8px 0;
        transition: 0.3s;
    }

    .forum-feature-card:hover {
        transform: translateX(10px);
        background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .feature-title {
        font-weight: 700;
        color: #011031;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Bar Informasi Biru Bawah */
    .info-bar-forum {
        background-color: #011031;
        padding: 30px 0;
        color: white;
    }

    .info-bar-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .info-text {
        font-weight: 600;
        font-size: 1.1rem;
        max-width: 600px;
    }

    .btn-yellow-forum {
        background-color: #ffc107;
        color: #000 !important;
        padding: 12px 30px;
        border-radius: 6px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
        display: inline-block;
    }

    .btn-yellow-forum:hover {
        background-color: #e0ac00;
        transform: scale(1.05);
    }

    @media (max-width: 768px) {
        .info-bar-flex { flex-direction: column; text-align: center; }
        .floating-card-forum h1 { font-size: 1.5rem; }
    }
</style>

<section class="hero-forum">
    <div class="floating-card-forum">
        <h1>Forum Anggota KADIN Bengkalis</h1>
    </div>
</section>

<div class="container content-forum">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <p class="forum-intro">
                Selamat datang di wadah komunikasi interaktif bagi seluruh pelaku usaha yang terdaftar sebagai anggota KADIN Kabupaten Bengkalis. Forum ini dirancang untuk mempererat sinergi, berbagi peluang bisnis, dan mendiskusikan solusi atas tantangan ekonomi daerah.
            </p>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="forum-feature-card">
                        <div class="feature-title">🤝 Networking</div>
                        <p class="mb-0">Perluas jaringan bisnis dengan sesama pengusaha lokal dan nasional.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="forum-feature-card">
                        <div class="feature-title">📢 Informasi Terkini</div>
                        <p class="mb-0">Dapatkan update regulasi pemerintah dan info hibah/bantuan usaha.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="forum-feature-card">
                        <div class="feature-title">💡 Diskusi Bisnis</div>
                        <p class="mb-0">Ruang konsultasi dan berbagi pengalaman antar pelaku usaha UMKM maupun besar.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="forum-feature-card">
                        <div class="feature-title">🚀 Peluang Investasi</div>
                        <p class="mb-0">Akses informasi proyek strategis dan peluang investasi di wilayah Bengkalis.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="info-bar-forum">
    <div class="container">
        <div class="info-bar-flex">
            <div class="info-text">
                KHUSUS UNTUK ANGGOTA AKTIF KADIN BENGKALIS, SILAHKAN LOGIN UNTUK MASUK KE RUANG DISKUSI
            </div>
            <div>
                <a href="#" class="btn-yellow-forum">Gabung Forum Sekarang</a>
            </div>
        </div>
    </div>
</section>

@endsection