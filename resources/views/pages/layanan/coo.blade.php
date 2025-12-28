@extends('layouts.main')

@section('content')
<style>
    /* Hero Section dengan Background Foto bg3.jpeg */
    .coo-hero {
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
    .coo-floating-card {
        position: absolute;
        bottom: -50px;
        background: white;
        width: 90%;
        max-width: 900px; /* Diperlebar sedikit agar lebih proporsional */
        padding: 50px 20px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        text-align: center;
        z-index: 10;
        border: 1px solid #f0f0f0;
    }

    .coo-floating-card h1 {
        color: #011031;
        font-weight: 800;
        font-size: 2.2rem;
        margin: 0;
        letter-spacing: 1px;
    }

    /* Konten Utama diperlebar */
    .coo-content-body {
        margin-top: 120px;
        padding-bottom: 70px;
    }

    .coo-text {
        color: #333;
        line-height: 1.8;
        font-size: 1.1rem;
        text-align: justify;
    }

    /* Bar Biru Info Lebih Lanjut diperlebar */
    .info-bar-blue {
        background-color: #011031;
        padding: 50px 0;
        color: white;
    }

    .info-bar-content {
        display: flex;
        justify-content: space-between; /* Membuat jarak antar elemen lebih lebar */
        align-items: center;
        max-width: 1100px; /* Membatasi lebar maksimal konten di dalam bar */
        margin: 0 auto;
        padding: 0 15px;
    }

    .info-title {
        font-weight: 700;
        font-size: 1.8rem;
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

    .info-item i, .info-item span.icon {
        font-size: 1.6rem;
    }

    @media (max-width: 992px) {
        .info-bar-content {
            flex-direction: column;
            gap: 30px;
            text-align: center;
        }
    }

    @media (max-width: 768px) {
        .coo-floating-card h1 {
            font-size: 1.6rem;
        }
    }
</style>

<section class="coo-hero">
    <div class="coo-floating-card">
        <h1>Certificate of Origin (COO)</h1>
    </div>
</section>

<section class="container coo-content-body">
    <div class="row">
        <div class="col-lg-12">
            <p class="coo-text">
                Sertifikat Asal (COO) adalah dokumen yang berfungsi sebagai bukti bahwa barang yang diekspor dalam suatu pengiriman telah diperoleh, diproduksi, atau diolah sepenuhnya di negara tertentu. COO dapat diminta oleh administrasi kepabeanan, importir, pengirim barang, atau bank untuk keperluan letter of credit. Penerbitan COO adalah fungsi penting yang disediakan oleh organisasi kamar dagang karena banyak negara menganggap mereka sebagai organisasi yang kredibel dan memerlukan mereka untuk mengautentikasi dokumen menggunakan segel atau stempel mereka.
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