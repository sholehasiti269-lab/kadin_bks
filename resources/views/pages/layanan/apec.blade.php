@extends('layouts.main')

@section('content')
<style>
    /* Hero Section dengan Background Foto bg3.jpeg */
    .apec-hero {
        position: relative;
        height: 400px;
        background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('assets/images/bg3.jpeg') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Kartu Putih Melayang */
    .apec-floating-card {
        position: absolute;
        bottom: -50px;
        background: white;
        width: 90%;
        max-width: 800px;
        padding: 40px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        text-align: center;
        z-index: 10;
    }

    .apec-floating-card h1 {
        color: #011031;
        font-weight: 800;
        font-size: 2rem;
        margin: 0;
    }

    /* Konten Utama */
    .apec-content-body {
        margin-top: 100px;
        padding-bottom: 60px;
    }

    .apec-text {
        color: #333;
        line-height: 1.8;
        font-size: 1rem;
        text-align: justify;
        margin-bottom: 20px;
    }

    /* Daftar Negara dengan 2 Kolom */
    .apec-list {
        columns: 2;
        -webkit-columns: 2;
        -moz-columns: 2;
        list-style-type: disc;
        padding-left: 40px;
        margin-bottom: 30px;
    }

    .apec-list li {
        margin-bottom: 5px;
        color: #333;
    }

    /* Bar Biru "Info Lebih Lanjut" */
    .info-bar-blue {
        background-color: #011031;
        padding: 40px 0;
        color: white;
    }

    .info-bar-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .info-title {
        font-weight: 700;
        font-size: 1.6rem;
        margin: 0;
    }

    .info-contact-wrapper {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 1.2rem;
        font-weight: 500;
    }

    .info-item .icon {
        font-size: 1.4rem;
    }

    @media (max-width: 768px) {
        .apec-list {
            columns: 1;
        }
        .info-bar-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        .info-item {
            justify-content: center;
        }
    }
</style>

<section class="apec-hero">
    <div class="apec-floating-card">
        <h1>APEC Business Travel Card</h1>
    </div>
</section>

<section class="container apec-content-body">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <p class="apec-text">
                ABTC adalah singkatan dari APEC Business Travel Card. ABTC adalah kartu perjalanan bisnis yang berlaku di hampir seluruh negara-negara anggota APEC yang mengimplementasikan skema kartu perjalanan bisnis
                 </p>
        </div>
    </div>
</section>

<section class="info-bar-blue">
    <div class="container">
        <div class="info-bar-content">
            <h2 class="info-title">Info Lebih Lanjut :</h2>
            
            <div class="info-contact-wrapper">
                <div class="info-item">
                    <span class="icon">📞</span>
                    <span>+6282452</span>
                </div>
                <div class="info-item">
                    <span class="icon">✉️</span>
                    <span>Sekretariat.kadin bengkalis.id</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection