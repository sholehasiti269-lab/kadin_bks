@extends('layouts.main')

@section('content')
<section class="header-banner-foto">
    <div class="header-overlay"></div>
</section>

<div class="container container-content pb-5">
    {{-- Main Title Card - Posisi naik menutupi separuh banner --}}
    <div class="main-title-box shadow text-center">
        <h2 class="fw-bold text-navy text-uppercase mb-0">Peraturan dan Pedoman Organisasi</h2>
        <div class="yellow-divider"></div>
    </div>

    <div class="document-list-wrapper mt-5">
        @php
            $docs = [
                [
                    'judul' => 'UU NOMOR 1 TAHUN 1987',
                    'link'  => asset('documents/uu_nomor_1_1987.pdf') 
                ],
                [
                    'judul' => 'Keppres Nomor 18 Tahun 2022 - ART',
                    'link'  => asset('documents/keppres_18_2022_art.pdf')
                ],
                [
                    'judul' => 'Keppres Nomor 18 Tahun 2022 - AD',
                    'link'  => asset('documents/keppres_18_2022_ad.pdf')
                ],
                [
                    'judul' => 'TATA CARA PENDAFTARAN DAN PENDAFTARAN ULANG ANGGOTA BIASA DAN ANGGOTA USAHA MIKRO DAN ULTRA MIKRO',
                    'link'  => '#'
                ],
                [
                    'judul' => 'TATA CARA PENDAFTARAN DAN PENDAFTARAN ULANG ANGGOTA LUAR BIASA DAN ANGGOTA LUAR BIASA TERCATAT',
                    'link'  => '#'
                ],
                [
                    'judul' => 'PEDOMAN BESARAN UANG PANGKAL, UANG IURAN, SUMBANGAN JASA LAYANAN KEANGGOTAAN, SERTA PERIMBANGAN PEMBAGIAN KEUANGAN',
                    'link'  => '#'
                ]
            ];
        @endphp

        @foreach($docs as $doc)
        <div class="document-item d-flex justify-content-between align-items-center shadow-sm mb-3">
            <div class="document-info">
                <h6 class="fw-bold text-navy mb-0 text-uppercase small-mobile">{{ $doc['judul'] }}</h6>
            </div>
            <div class="document-action">
                <a href="{{ $doc['link'] }}" target="_blank" class="btn btn-navy-pill px-4 py-2">Lihat Dokumen</a>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    /* Background Foto & Overlay */
    .header-banner-foto {
        background-image: url("{{ asset('assets/images/bg3.jpeg') }}");
        background-size: cover;
        background-position: center;
        height: 350px; /* Tinggi banner */
        width: 100%;
        position: relative;
    }

    .header-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.5); /* Gelap transparan */
        z-index: 1;
    }

    /* Layout & Floating Title Card */
    .container-content { 
        position: relative; 
        z-index: 10;
    }

    .main-title-box { 
        background: white; 
        border-radius: 15px; 
        padding: 60px 30px; 
        margin: -100px auto 40px; /* -100px membuat card naik separuh ke banner */
        max-width: 1000px;
        border-bottom: 5px solid #ffc107;
    }

    .yellow-divider { 
        width: 80px; 
        height: 4px; 
        background: #ffc107; 
        margin: 20px auto 0; 
        border-radius: 2px;
    }

    /* List Design */
    .document-list-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }

    .document-item {
        background: white;
        border-radius: 50px; 
        padding: 18px 35px;
        border: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }

    .document-item:hover {
        transform: translateX(10px);
        border-color: #ffc107;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
    }

    .text-navy { color: #002147; }

    /* Button Style */
    .btn-navy-pill {
        background-color: #002147;
        color: white;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
        transition: 0.3s;
        border: 2px solid #002147;
    }

    .btn-navy-pill:hover {
        background-color: transparent;
        color: #002147;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header-banner-foto { height: 250px; }
        .main-title-box { margin-top: -80px; padding: 40px 20px; }
        .document-item {
            flex-direction: column;
            text-align: center;
            border-radius: 20px;
            padding: 20px;
        }
        .document-action { margin-top: 15px; width: 100%; }
        .btn-navy-pill { display: block; width: 100%; }
        .small-mobile { font-size: 0.8rem; }
    }
</style>
@endsection