@extends('layouts.main')

@section('content')
<div class="header-banner-custom"></div>

<div class="container container-content pb-5">
    <div class="main-title-box shadow-sm text-center">
        <h1 class="fw-bold text-navy">Kontak</h1>
    </div>

    <div class="row justify-content-center mt-5">
        <div class="col-lg-8">
            <div class="contact-card p-4 p-md-5">
                <h2 class="text-center fw-bold text-navy mb-5">Hubungi Kami</h2>
                
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold">Email :</label>
                        <input type="email" name="email" class="form-control custom-input-yellow" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nama Depan :</label>
                        <input type="text" name="first_name" class="form-control custom-input-yellow" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nama Belakang :</label>
                        <input type="text" name="last_name" class="form-control custom-input-yellow" required>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold">Pesan/Pertanyaan :</label>
                        <textarea name="message" class="form-control custom-input-yellow" rows="5" required></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-navy-send px-5 py-2 fw-bold">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row mt-5 pt-4 text-center">
        <div class="col-md-6 mb-4">
            <h5 class="fw-bold text-navy mb-3">Sosial Media</h5>
            <div class="d-flex justify-content-center gap-3">
                <a href="#" class="social-icon-circle"><i class="bi bi-facebook"></i></a>
                <a href="#" class="social-icon-circle"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <h5 class="fw-bold text-navy mb-3">Telepon</h5>
            <p class="fs-5 fw-semibold">+628....</p>
        </div>
    </div>
</div>

<style>
    /* Global Page Styles */
    .header-banner-custom {
        /* Mengganti gradasi warna menjadi gambar bg3.jpeg */
        /* Ditambahkan overlay linear-gradient agar teks judul putih/hitam lebih terbaca */
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                    url('{{ asset('assets/images/bg3.jpeg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 350px;
        width: 100%;
    }

    .container-content {
        margin-top: -120px;
        position: relative;
    }

    .main-title-box {
        background: white;
        padding: 50px 20px;
        border-radius: 15px;
        max-width: 800px;
        margin: 0 auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
    }

    .text-navy { color: #011031; }

    /* Form Styles */
    .custom-input-yellow {
        background-color: #ffd700 !important; 
        border: none;
        border-radius: 8px;
        padding: 12px;
        transition: 0.3s;
    }

    .custom-input-yellow:focus {
        box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
        transform: translateY(-2px);
    }

    .btn-navy-send {
        background-color: #011031;
        color: white;
        border-radius: 8px;
        transition: 0.3s;
        border: 2px solid #011031;
    }

    .btn-navy-send:hover {
        background-color: transparent;
        color: #011031;
    }

    /* Social Icons */
    .social-icon-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border: 2px solid #011031;
        border-radius: 50%;
        color: #011031;
        font-size: 1.2rem;
        text-decoration: none;
        transition: 0.3s;
    }

    .social-icon-circle:hover {
        background-color: #011031;
        color: #ffd700;
    }

    @media (max-width: 768px) {
        .main-title-box { padding: 30px 15px; }
        .header-banner-custom { height: 250px; }
        .container-content { margin-top: -80px; }
    }
</style>
@endsection