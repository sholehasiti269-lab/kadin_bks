@extends('layouts.main')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            {{-- 1. Judul dan Info --}}
            <h1 class="fw-bold mb-3">{{ $berita->judul }}</h1>
            <p class="text-muted"><i class="bi bi-calendar-event"></i> {{ $berita->created_at->format('d M Y') }}</p>

            {{-- 2. Gambar Utama --}}
            <div class="main-image mb-4">
                @if($berita->gambar)
                    <img src="{{ asset('images/berita/' . $berita->gambar) }}" class="img-fluid rounded shadow w-100" style="max-height: 500px; object-fit: cover;" alt="Gambar Utama">
                @endif
            </div>

            {{-- 3. Konten Berita --}}
            <div class="content-text fs-5 mb-5" style="line-height: 1.8; text-align: justify;">
                {!! nl2br(e($berita->konten)) !!}
            </div>

            <hr>

            {{-- 4. Galeri Gambar Lainnya --}}
            @php
                // Pastikan data didecode jika masih berupa string JSON
                $galeri = is_array($berita->gambar_lainnya) ? $berita->gambar_lainnya : json_decode($berita->gambar_lainnya, true);
            @endphp

            @if(!empty($galeri) && count($galeri) > 0)
                <h4 class="fw-bold mb-3 mt-5">🖼️ Galeri Foto</h4>
                <div class="row g-3">
                    @foreach($galeri as $img)
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="{{ asset('images/berita/' . $img) }}" target="_blank">
                                <img src="{{ asset('images/berita/' . $img) }}" class="img-fluid rounded shadow-sm border" style="height: 150px; width: 100%; object-fit: cover;" alt="Galeri">
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- 5. Video Pendukung --}}
            @php
                $videos = is_array($berita->video) ? $berita->video : json_decode($berita->video, true);
            @endphp

            @if(!empty($videos) && count($videos) > 0)
                <h4 class="fw-bold mb-3 mt-5">🎥 Video Terkait</h4>
                <div class="row">
                    @foreach($videos as $vid)
                        <div class="col-md-6 mb-3">
                            <video controls class="w-100 rounded shadow">
                                <source src="{{ asset('videos/berita/' . $vid) }}" type="video/mp4">
                                Browser Anda tidak mendukung pemutaran video.
                            </video>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-5">
                <a href="{{ url('/') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection