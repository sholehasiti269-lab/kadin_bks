@extends('layouts.main')

@section('content')
<section class="header-banner-ketua">
    <div class="header-overlay"></div>
</section>

<section class="ketua-umum-section pb-5">
    <div class="container">
        {{-- Card Judul - Margin negatif ditingkatkan menjadi -200px --}}
        <div class="main-title-box shadow-lg text-center position-relative">
            <h1 class="fw-bold text-navy mb-0">
                KETUA UMUM KADIN <span class="text-warning-custom">KABUPATEN BENGKALIS</span>
            </h1>
            <div class="title-divider mx-auto mt-3"></div>
        </div>

        @if($ketua_umum)
        <div class="row g-5 align-items-start px-md-4 mt-5">
            {{-- Bagian Foto --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                    <div class="foto-container bg-light">
                        <img src="{{ asset('storage/'.$ketua_umum->foto_path) }}" 
                             class="img-fluid w-100 object-fit-cover shadow-sm"
                             style="height: 480px;">
                    </div>
                </div>
            </div>

            {{-- Bagian Informasi --}}
            <div class="col-lg-8">
                <div class="ps-lg-3">
                    <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill fw-bold">PROFIL KETUA</span>
                    <h2 class="nama-ketua fw-extrabold text-navy mb-4">{{ $ketua_umum->nama_lengkap }}</h2>

                    <div class="deskripsi-box mb-5">
                        <h5 class="fw-bold text-muted border-bottom pb-2 mb-3">NAMA</h5>
                        <div class="text-secondary leading-relaxed fs-6">
                            {!! nl2br(e($ketua_umum->deskripsi_biodata)) !!}
                        </div>
                    </div>

                    <div class="detail-info card border-0 bg-light p-4 rounded-4 shadow-sm">
                        <h5 class="fw-bold text-navy mb-3">Biodata Singkat</h5>
                        <div class="row gy-3">
                            <div class="col-sm-4 text-muted fw-bold text-uppercase small">Nama Lengkap</div>
                            <div class="col-sm-8 text-dark">: {{ $ketua_umum->nama_lengkap }}</div>
                            
                            <div class="col-sm-4 text-muted fw-bold text-uppercase small">Pendidikan</div>
                            <div class="col-sm-8 text-dark">: {{ $ketua_umum->pendidikan_terakhir }}</div>
                            
                            <div class="col-sm-4 text-muted fw-bold text-uppercase small">Periode Jabatan</div>
                            <div class="col-sm-8 text-dark">: <span class="badge bg-navy px-3">{{ $ketua_umum->periode_jabatan }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

<style>
    .text-navy { color: #002147; }
    .bg-navy { background-color: #002147; color: #fff; }
    .text-warning-custom { color: #ffb400; }
    
    .header-banner-ketua {
        background-image: url("{{ asset('assets/images/bg3.jpeg') }}");
        background-size: cover;
        background-position: center;
        height: 400px;
        width: 100%;
        position: relative;
    }

    .header-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        z-index: 1;
    }

    /* PERUBAHAN UTAMA: Margin negatif diperbesar */
    .main-title-box {
        background: white;
        padding: 60px 30px;
        border-radius: 15px;
        max-width: 900px;
        /* Menarik card ke atas hingga separuh banner */
        margin: -210px auto 0; 
        z-index: 20;
        position: relative;
        border-bottom: 5px solid #ffb400; /* Aksen garis bawah kuning */
    }

    .ketua-umum-section {
        background-color: #ffffff;
        position: relative;
        z-index: 10;
        /* Tambahkan padding agar konten profil tidak terlalu mepet card judul */
        padding-top: 20px; 
    }

    .title-divider {
        width: 100px;
        height: 4px;
        background-color: #ffb400;
        border-radius: 2px;
    }

    .nama-ketua {
        font-size: 2.5rem;
        font-weight: 800;
    }

    @media (max-width: 768px) {
        .header-banner-ketua { height: 300px; }
        .main-title-box { 
            margin: -150px 15px 0; 
            padding: 40px 15px;
        }
        .main-title-box h1 { font-size: 1.2rem; }
    }
</style>
@endsection