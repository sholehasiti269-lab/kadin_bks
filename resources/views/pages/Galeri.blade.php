@extends('layouts.main')

@section('content')
<div class="header-banner-gallery">
    <div class="header-overlay"></div>
</div>

<div class="container container-content pb-5">
    <div class="main-title-box shadow-sm text-center">
        <h1 class="fw-bold text-navy">Galeri Kegiatan</h1>
    </div>

    <div class="gallery-tabs-container mt-5">
        <div class="d-flex justify-content-center gap-3" role="tablist">
            <button class="btn btn-gallery active" id="pills-foto-tab" data-bs-toggle="pill" data-bs-target="#foto-kegiatan" type="button" role="tab" aria-controls="foto-kegiatan" aria-selected="true">
                Foto Kegiatan
            </button>
            <button class="btn btn-gallery" id="pills-video-tab" data-bs-toggle="pill" data-bs-target="#video-kegiatan" type="button" role="tab" aria-controls="video-kegiatan" aria-selected="false">
                Video Kegiatan
            </button>
        </div>
        
        <div class="gallery-divider"></div>

        <div class="tab-content mt-4" id="galleryContent">
            
            <div class="tab-pane fade show active" id="foto-kegiatan" role="tabpanel" aria-labelledby="pills-foto-tab">
                <div class="row g-4">
                    @forelse($photos ?? [] as $photo)
                        <div class="col-md-4">
                            <div class="card gallery-card border-0 shadow-sm h-100">
                                <div class="position-relative overflow-hidden">
                                    <img src="{{ asset('storage/'.$photo->image) }}" class="card-img-top gallery-img" alt="{{ $photo->title }}">
                                    <div class="img-overlay-actions">
                                        <button onclick="copyToClipboard('{{ asset('storage/'.$photo->image) }}')" class="btn btn-light btn-sm shadow-sm">
                                            <i class="fas fa-link me-1"></i> Salin Link
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title text-navy fw-bold">{{ $photo->title }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($photo->description, 100) }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-muted fst-italic">Belum ada foto kegiatan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="tab-pane fade" id="video-kegiatan" role="tabpanel" aria-labelledby="pills-video-tab">
                <div class="row g-4">
                    @forelse($videos ?? [] as $video)
                        <div class="col-md-4">
                            <div class="card gallery-card border-0 shadow-sm h-100">
                                <div class="position-relative overflow-hidden bg-black d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-play-circle text-white fa-3x opacity-75"></i>
                                    <div class="img-overlay-actions">
                                        <button onclick="window.open('{{ $video->link }}', '_blank')" class="btn btn-light btn-sm shadow-sm me-2">
                                            <i class="fas fa-play me-1"></i> Tonton
                                        </button>
                                        <button onclick="copyToClipboard('{{ $video->link }}')" class="btn btn-light btn-sm shadow-sm">
                                            <i class="fas fa-link"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title text-navy fw-bold">{{ $video->title }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($video->description, 100) }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-muted fst-italic">Belum ada video kegiatan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Link berhasil disalin ke clipboard!');
        }, function(err) {
            console.error('Gagal menyalin link: ', err);
        });
    }
</script>

<style>
    /* Header & Layout */
    .header-banner-gallery {
        background-image: url("{{ asset('assets/images/bg3.jpeg') }}");
        background-size: cover;
        background-position: center;
        height: 400px;
        width: 100%;
        position: relative;
    }
    .header-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.3);
    }
    .container-content { margin-top: -120px; position: relative; z-index: 10; }
    .main-title-box { background: white; padding: 50px 20px; border-radius: 15px; max-width: 800px; margin: 0 auto; }
    
    /* Tombol Tools Kuning Sesuai Gambar */
    .btn-gallery {
        background-color: #ffc107; /* Kuning */
        color: #000;
        font-weight: 700;
        padding: 10px 40px;
        border-radius: 5px;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-gallery.active {
        background-color: #ffc107 !important;
        color: #000 !important;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .btn-gallery:hover {
        background-color: #e0ac06;
        color: #000;
    }

    /* Garis Divider Panjang */
    .gallery-divider {
        width: 100%;
        height: 2px;
        background-color: #d1d1d1;
        margin: 25px 0;
    }

    /* Kartu Galeri */
    .gallery-card { transition: all 0.3s ease; border-radius: 12px; overflow: hidden; }
    .gallery-card:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .gallery-img { height: 200px; object-fit: cover; transition: transform 0.5s ease; }
    .gallery-card:hover .gallery-img { transform: scale(1.1); }
    
    .img-overlay-actions {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 33, 71, 0.4); display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: opacity 0.3s ease;
    }
    .gallery-card:hover .img-overlay-actions { opacity: 1; }
    
    .text-navy { color: #002147; }
</style>
@endsection6655