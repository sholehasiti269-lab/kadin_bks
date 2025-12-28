@extends('layouts.main')

@section('content')

<div class="hero-image position-relative">
    <img src="{{ asset('assets/images/bg3.jpeg') }}"
         class="hero-img position-absolute top-0 start-0 w-100 h-100">
    <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>
</div>

<div class="container container-content pb-5">

    <div class="main-title-box shadow-sm text-center">
        <h1 class="fw-bold text-navy">Keanggotaan</h1>
        <div class="yellow-line mx-auto"></div>
    </div>

    <div class="row justify-content-center mt-5">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm p-4 p-md-5 text-center bg-light-soft rounded-4">
                <h3 class="fw-bold text-navy mb-4">
                    Buka berbagai peluang <br>
                    dengan menjadi bagian dari KADIN
                </h3>

                <p class="text-muted leading-relaxed mx-auto" style="max-width: 850px;">
                    Anggota Kadin adalah Pengusaha Indonesia, baik orang perseorangan,
                    persekutuan atau badan hukum, yang mendirikan dan menjalankan usahanya
                    secara tetap dan terus-menerus, serta Organisasi Perusahaan yang
                    keanggotaannya terbuka bagi BUMN, BUMD, Koperasi, dan Badan Usaha Swasta.
                </p>

                <div class="mt-4">
                    <a href="https://anggota.kadinindonesia.id/"
                       target="_blank"
                       class="btn btn-yellow-kadin px-5 py-3 fw-bold shadow-sm">
                        DAFTAR SEKARANG
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 pt-4">
        <h4 class="text-center fw-bold text-navy mb-4">Jenis Anggota KADIN</h4>
        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <div class="card-membership shadow-sm">
                    <h6 class="fw-bold mb-0">Anggota Biasa (AB)</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-membership shadow-sm">
                    <h6 class="fw-bold mb-0">Anggota Usaha Mikro <br> & Ultra Mikro</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-membership shadow-sm">
                    <h6 class="fw-bold mb-0">Anggota Luar Biasa (ALB)</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* 1. Reset Body agar tidak ada padding otomatis dari Bootstrap */
body {
    padding-top: 0 !important;
}

/* 2. Style Navbar agar Solid Navy (Sesuai Gambar Referensi) */
.navbar-custom {
    background-color: #011031 !important; /* Navy Solid sesuai gambar */
    position: fixed !important;
    width: 100%;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    padding: 10px 0;
}

/* 3. Hero Image Tanpa Celah (Mulai dari koordinat 0) */
.hero-image {
    height: 500px;
    width: 100%;
    position: relative;
    overflow: hidden;
    margin-top: 0; /* Pastikan nempel ke atas */
}

.hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 1;
}

.hero-overlay {
    background: rgba(1, 16, 49, 0.6); /* Overlay gelap agar teks terbaca */
    z-index: 2;
}

/* 4. Content Positioning (Menyentuh Hero Image) */
.container-content {
    margin-top: -150px; /* Menarik box judul ke atas hero */
    position: relative;
    z-index: 10;
}

/* 5. Box Judul Putih */
.main-title-box {
    background: #ffffff;
    padding: 40px 20px;
    border-radius: 20px;
    max-width: 600px;
    margin: 0 auto;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    border-bottom: 5px solid #ffd700;
}

/* 6. Typography & Colors */
.text-navy { color: #011031; }
.yellow-line {
    width: 60px;
    height: 4px;
    background: #ffd700;
    margin: 15px auto 0;
    border-radius: 2px;
}

/* 7. Membership Cards */
.card-membership {
    background-color: #011031;
    color: #fff;
    border-radius: 15px;
    border: 2px solid #ffd700;
    padding: 30px 15px;
    text-align: center;
    transition: 0.3s ease;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-membership:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(1, 16, 49, 0.3);
}

.btn-yellow-kadin {
    background-color: #ffd700;
    color: #011031;
    font-weight: 700;
    padding: 12px 35px;
    border-radius: 50px; /* Sesuai gambar Daftar Anggota */
    transition: 0.3s;
}

.btn-yellow-kadin:hover {
    background-color: #fff;
    color: #011031;
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .hero-image { height: 350px; }
    .container-content { margin-top: -80px; }
}
</style>

@endsection