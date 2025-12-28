@extends('layouts.main')

@section('content')
    
    @php
        use Illuminate\Support\Str;

        // 1. Identifikasi Jenis Konten
        $isProgram = ($data instanceof \App\Models\Program);
        $isiKonten = $isProgram ? $data->deskripsi : $data->konten;
        $publisher = $data->user ? $data->user->name : 'Admin Kadin';

        // 2. Perbaikan Path Gambar (Solusi Gambar Tidak Muncul)
        // Jika di database sudah ada kata 'storage/', langsung pakai. 
        // Jika tidak, baru tambahkan folder images/berita atau images/program.
        if (Str::contains($data->gambar, 'storage/')) {
            $finalPath = $data->gambar;
        } else {
            $folder    = $isProgram ? 'program' : 'berita';
            $finalPath = 'images/' . $folder . '/' . $data->gambar;
        }
    @endphp

<style>
    .content-wrapper, .main-footer { 
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    .tight-container {
        margin-top: 0px; 
        padding-top: 20px;
        background-color: #f4f6f9;
        min-height: 100vh;
    }
    .custom-sticky {
        position: -webkit-sticky;
        position: sticky;
        top: 90px;
        z-index: 10;
        height: fit-content;
    }
    .article-card {
        border: none;
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05) !important;
    }
    .main-img-box img {
        width: 100%;
        max-height: 450px;
        object-fit: contain; /* Agar logo tidak terpotong */
        background-color: #f8f9fa;
    }
    .content-header { display: none !important; }
    .content-text {
        line-height: 1.8;
        font-size: 1.1rem;
        color: #333;
        text-align: justify;
    }
</style>

<div class="tight-container container-fluid px-md-5">
    <div class="row">
        <div class="col-lg-8">
            <article class="article-card mb-4">
                {{-- BAGIAN GAMBAR --}}
                @if($data->gambar)
                <div class="main-img-box">
                    <img src="{{ asset($finalPath) }}" 
                         alt="{{ $data->judul }}"
                         onerror="this.src='https://via.placeholder.com/800x400?text=Gambar+Tidak+Ditemukan+di+Folder'">
                </div>
                @endif

                <div class="p-4 p-md-5">
                    {{-- Box putih kosong sudah dihapus di sini --}}
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="far fa-calendar-alt mr-1 text-primary"></i> 
                            {{ $data->created_at->translatedFormat('l, d F Y') }}
                        </small>
                    </div>
                    
                    <h1 class="font-weight-bold text-dark mb-2" style="font-size: 2.2rem; letter-spacing: -0.5px;">
                        {{ $data->judul }}
                    </h1>
                

                    <hr>

                    <div class="content-text">
                        {!! nl2br(e($isiKonten)) !!}
                    </div>

                    <div class="mt-5 pt-3 border-top">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </article>
        </div>

        <div class="col-lg-4">
            <div class="custom-sticky">
                {{-- Box Status / Informasi Publikasi --}}
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
                    <h6 class="font-weight-bold text-uppercase small mb-3 text-muted">Informasi Publikasi</h6>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-secondary">Kategori:</span>
                        <span class="small font-weight-bold">{{ $isProgram ? 'Program Kerja' : 'Berita' }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-secondary">Tanggal:</span>
                        <span class="small font-weight-bold">{{ $data->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-secondary">Diterbitkan Oleh:</span>
                        <span class="small font-weight-bold text-primary">{{ $publisher }}</span>
                    </div>
                </div>

                {{-- Box Video --}}
                @if($data->video)
                <div class="card border-0 shadow-sm p-3" style="border-radius: 12px;">
                    <h6 class="font-weight-bold text-uppercase small mb-3 text-muted px-2">Video Terkait</h6>
                    <div class="rounded overflow-hidden shadow-sm">
                        <video controls class="w-100 bg-dark" style="display: block;">
                            <source src="{{ asset('videos/' . ($isProgram ? 'program' : 'berita') . '/' . $data->video) }}" type="video/mp4">
                        </video>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection