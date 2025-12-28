@extends('layouts.main')

@section('content')
<style>
    /* Hero Section dengan Background Foto bg3.jpeg */
    .wiki-hero {
        position: relative;
        height: 400px;
        background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ asset('assets/images/bg3.jpeg') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
    }

    /* Kartu Putih Melayang */
    .wiki-floating-card {
        position: absolute;
        bottom: -60px;
        background: white;
        width: 90%;
        max-width: 900px;
        padding: 55px 20px;
        border-radius: 10px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        text-align: center;
        z-index: 10;
        border: 1px solid #f0f0f0;
    }

    .wiki-floating-card h1 {
        color: #011031;
        font-weight: 800;
        letter-spacing: 12px;
        text-transform: uppercase;
        margin: 0;
        font-size: 2.8rem;
    }

    /* Konten Teks */
    .wiki-content-section {
        margin-top: 130px;
        padding-bottom: 70px;
    }

    .wiki-text {
        color: #444;
        line-height: 1.8;
        font-size: 1.1rem;
        text-align: justify;
    }

    .wiki-list {
        list-style: none;
        padding-left: 0;
        margin-top: 25px;
    }

    .wiki-list li {
        position: relative;
        padding-left: 30px;
        margin-bottom: 12px;
        color: #333;
    }

    .wiki-list li::before {
        content: "•";
        color: #333;
        font-weight: bold;
        font-size: 1.4rem;
        position: absolute;
        left: 0;
        top: -4px;
    }

    /* Bar Biru Bawah */
    .wiki-cta-bar {
        background-color: #011031;
        padding: 25px 0;
        color: white;
    }

    .wiki-btn-yellow {
        background-color: #ffd700;
        color: #011031 !important;
        font-weight: 800;
        padding: 10px 35px;
        border-radius: 6px;
        text-transform: uppercase;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        font-size: 14px;
    }
</style>

<section class="wiki-hero">
    <div class="wiki-floating-card">
        <h1>WIKIEXPORT</h1>
    </div>
</section>

<section class="container wiki-content-section">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <p class="wiki-text mb-4">
                WikiExport adalah platform informasi dan chatbot bagi Wirausaha Kecil Menengah yang tertarik untuk masuk dalam program business matching ekspor-impor. Platform WikiExport dikelola oleh Lembaga Wirausaha Ekspor di bawah Kamar Dagang Dan Industri Indonesia.
            </p>
            
            <p class="wiki-text mb-5">
                WikiExport adalah platform informasi dan chat bot bagi Wirausaha Kecil Menengah yang tertarik untuk masuk dalam program business matching ekspor-impor. Platform WikiExport dikelola oleh Lembaga Wirausaha Ekspor di bawah Kamar Dagang Dan Industri Indonesia.
            </p>

            <div class="mt-4">
                <p class="fw-bold text-dark fs-5 mb-3">WikiExport membantu membuka akses informasi dan memberikan legitimasi layak ekspor bagi wirausaha:</p>
                <ul class="wiki-list wiki-text">
                    <li>Menjadi pusat informasi yang terkurasi bagi UKM siap ekspor</li>
                    <li>Meningkatkan kapasitas UMKM dengan Micro Learning</li>
                    <li>Memberikan kredibilitas siap export melalui kursus dan sertifikasi</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="wiki-cta-bar">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center px-lg-5">
        <h4 class="m-0 fw-bold text-uppercase" style="letter-spacing: 2px;">KUNJUNGI WEBSITE WIKIEXPORT</h4>
        <a href="https://wikiexport.ai" target="_blank" class="wiki-btn-yellow mt-3 mt-md-0 shadow-sm">
            Kunjungi Website
        </a>
    </div>
</section>
@endsection