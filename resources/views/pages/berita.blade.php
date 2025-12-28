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
        <h1> Kabar Kadin Bengkalis</h1>
    </div>
</section>
<!-- ================= MAIN ================= -->
<main class="max-w-6xl mx-auto mt-32 relative z-10 px-4 pb-20">

    <!-- SEARCH CARD -->
    <div class="bg-gray-200 p-6 rounded-lg shadow-md max-w-md mx-auto mb-12">
        <h3 class="font-bold mb-1 text-sm">Berita v</h3>
        <p class="text-xs mb-2 text-gray-600">Cari Judul Berita</p>

        <div class="flex gap-2">
            <input type="text"
                   placeholder="Ketikan Judul Berita"
                   class="w-full p-2 border rounded text-sm">
            <button class="bg-[#001f3f] text-white px-4 py-2 rounded text-sm">
                Cari
            </button>
        </div>

        <button class="text-xs mt-2 border border-gray-400 px-3 py-1 rounded bg-white">
            Refresh
        </button>
    </div>

    <!-- NEWS LIST -->
    <div class="space-y-6">
        @for ($i = 0; $i < 2; $i++)
        <div class="bg-white p-4 rounded-lg shadow
                    flex flex-col md:flex-row gap-6
                    border border-gray-100">

            <img src="{{ asset('images/news-sample.jpg') }}"
                 class="w-full md:w-64 h-40 object-cover rounded">

            <div class="flex-1">
                <div class="flex gap-2 mb-2">
                    <span class="bg-blue-900 text-white text-[10px] px-2 py-1 rounded uppercase">
                        Seputar Kadin Indonesia
                    </span>
                    <span class="bg-blue-700 text-white text-[10px] px-2 py-1 rounded uppercase">
                        Seputar Kadin Bengkalis
                    </span>
                </div>

                <h2 class="text-xl font-bold text-blue-900 mb-2 leading-tight">
                    Rapimprov Kadin Bengkalis 2025: Penguatan Ekosistem Usaha dan
                    Pemberdayaan Pekerja Migran
                </h2>

                <p class="text-gray-600 text-sm line-clamp-2">
                    Kamar Dagang dan Industri (Kadin) Provinsi Riau menggelar
                    Rapat Pimpinan Provinsi (Rapimprov) tahun 2025...
                </p>

                <p class="text-gray-400 text-[10px] mt-4 uppercase">
                    20 Nov 2025
                </p>
            </div>
        </div>
        @endfor
    </div>

</main>
@endsection