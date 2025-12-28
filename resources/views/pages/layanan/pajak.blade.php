@extends('layouts.main')

@section('content')
<style>
    /* Hero Section dengan Background Foto */
    .hero-pajak {
        position: relative;
        height: 400px;
        background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('assets/images/bg3.jpeg') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Kartu Putih Melayang untuk Judul */
    .floating-card-pajak {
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

    .floating-card-pajak h1 {
        color: #011031;
        font-weight: 800;
        font-size: 1.8rem;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Area Konten Utama */
    .content-pajak {
        margin-top: 100px;
        padding-bottom: 60px;
        text-align: center;
    }

    .poster-img {
        /* UKURAN POSTER DIPERKECIL DI SINI */
        max-width: 300px; 
        width: 100%;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    .pajak-description {
        color: #333;
        line-height: 1.8;
        font-size: 1.05rem;
        max-width: 900px;
        margin: 0 auto 20px auto;
        text-align: justify;
    }

    /* Bar Informasi Biru Gelap di Bawah */
    .info-bar-pajak {
        background-color: #011031;
        padding: 25px 0;
        color: white;
    }

    .info-bar-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .schedule-text {
        font-weight: 700;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-action-pajak {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .btn-yellow-pajak {
        background-color: #ffc107;
        color: #000 !important;
        padding: 8px 35px;
        border-radius: 5px;
        font-weight: 700;
        text-decoration: none;
        font-size: 0.9rem;
        transition: 0.3s;
        text-align: center;
    }

    .btn-yellow-pajak:hover {
        background-color: #e0ac00;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .floating-card-pajak h1 { font-size: 1.4rem; }
        .info-bar-flex { flex-direction: column; text-align: center; }
        .poster-img { max-width: 250px; } /* Lebih kecil lagi di HP */
    }
</style>

<section class="hero-pajak">
    <div class="floating-card-pajak">
        <h1>KONSULTASI PAJAK & LAPORAN KEUANGAN</h1>
    </div>
</section>

<section class="container content-pajak">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <img src="{{ asset('assets/images/poster_pajak.jpg') }}" alt="Poster Pajak" class="poster-img">

            <p class="pajak-description">
                Merupakan Layanan yang diberikan oleh KADIN Kabupaten Bengkalis bekerjasama dengan LKP Sahabat Prestasi, layanan ini diberikan khusus bagi Anggota KADIN Kabupaten Bengkalis baik untuk Perusahaan ataupun UMKM dan Umum.
            </p>
            <p class="pajak-description">
                Layanan ini akan memberikan Edukasi dan Konsultasi tentang Pembukuan Keuangan dan Perpajakan.
            </p>
        </div>
    </div>
</section>

<section class="info-bar-pajak">
    <div class="container">
        <div class="info-bar-flex">
            <div class="schedule-text">
                SETIAP HARI RABU, JAM 09.30 s/d 16.30 WIB
            </div>
            <div class="btn-action-pajak">
                <a href="#" class="btn-yellow-pajak">Daftar</a>
                <a href="#" class="btn-yellow-pajak">Info Lebih Lanjut</a>
            </div>
        </div>
    </div>
</section>

@endsection