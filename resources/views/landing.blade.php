@php
    // 1. Ambil data popup terbaru dari Program & Berita
    $popProgram = \App\Models\Program::where('is_popup', 1)->latest()->first();
    $popBerita  = \App\Models\Berita::where('is_popup', 1)->latest()->first();

    // 2. Tentukan mana yang muncul (Yang terbaru diupdate)
    $popup = null;
    if ($popProgram && $popBerita) {
        $popup = ($popProgram->updated_at > $popBerita->updated_at) ? $popProgram : $popBerita;
    } else {
        $popup = $popProgram ?? $popBerita;
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KADIN Bengkalis - Penggerak Inovasi & Ekonomi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        /* --- CSS BAWAAN ANDA --- */
        .navbar-custom { background-color: #011031ff; padding: 15px 0; position: fixed; top: 0; width: 100%; z-index: 1000; box-shadow: 0 5px 12px rgba(0,0,0,0.2); }
        .navbar-container { display: flex; justify-content: space-between; align-items: center; }
        .logo-area { display: flex; align-items: center; gap: 12px; text-decoration: none !important; }
        .logo-img { height: 50px; width: auto; }
        .logo-text-nav { color: #f8f8f6ff; font-weight: 800; font-size: 0.8rem; text-transform: uppercase; margin: 0; }
        .nav-menu { display: flex; align-items: center; gap: 15px; }
        .nav-menu a { color: white; text-decoration: none; font-size: 14px; font-weight: 600; text-transform: uppercase; }
        .nav-menu a:hover { color: #ffd700; }
        .daftar-anggota { background: #ffd700; color: #011031 !important; border-radius: 50px; padding: 8px 20px !important; transition: 0.3s; }
        .daftar-anggota:hover { background: #fff; }
        .dropdown { position: relative; }
        .dropdown-content { display: none; position: absolute; background: white; min-width: 220px; box-shadow: 0 8px 16px rgba(0,0,0,0.2); top: 100%; border-radius: 8px; padding: 10px 0; }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown-content a { color: #333 !important; padding: 8px 20px; display: block; text-transform: none; font-weight: 500; }
        .dropdown-content a:hover { background-color: #f8f9fa; color: #011031 !important; }
        .hero-section { position: relative; height: 100vh; display: flex; align-items: center; justify-content: center; overflow: hidden; background-color: #000; }
        .bg-slideshow { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; }
        .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 2s ease-in-out; filter: brightness(0.4) contrast(1.1); }
        .slide.active { opacity: 1 !important; }
        .hero-content { position: relative; z-index: 3; text-align: center; width: 90%; }
        .hero-line h1, .hero-line h2, .btn-lebih-lanjut { margin: 0; text-transform: uppercase; font-weight: 900; letter-spacing: 3px; background: linear-gradient(to bottom, #fff3b0 0%, #ffd700 50%, #b8860b 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.5)); opacity: 0; transform: translateY(40px); animation: fadeInUp 1.2s ease forwards; }
        .line-1 { font-size: 4.5rem; animation-delay: 0.3s; }
        .line-2 { font-size: 3.5rem; animation-delay: 0.6s; }
        .line-3 { font-size: 3.5rem; animation-delay: 0.9s; }
        .btn-lebih-lanjut { display: inline-block; margin-top: 30px; padding: 12px 40px; background: #ffd700; -webkit-text-fill-color: #000; color: #000; text-decoration: none; border-radius: 50px; animation-delay: 1.2s; font-size: 1rem; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: none; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important; }
        footer { background: #011031; color: white; padding: 50px 0 20px; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 40px; padding-top: 20px; text-align: center; font-size: 12px; opacity: 0.7; }

        /* --- PERBAIKAN POPUP MODERN (FIXED SIZE) --- */
        #autoPopup .modal-content {
            background: transparent !important;
            border: none !important;
        }
        
        #autoPopup .modal-dialog {
            max-width: 900px; /* Lebar yang ideal */
        }

        .popup-wrapper-clean {
            display: flex;
            background: #ffffff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            height: 480px; /* TINGGI DIKUNCI DI SINI AGAR TIDAK MELAR */
        }

        /* Area Gambar Kiri */
        .popup-image-container {
            flex: 1.1; 
            height: 100%;
            background: #011031;
            position: relative;
        }

        .popup-image-container img {
            width: 100%;
            height: 100%;
            /* KUNCI: Memotong gambar otomatis agar pas kotak tanpa penyok */
            object-fit: cover; 
            object-position: center;
        }

        /* Area Teks Kanan */
        .popup-text-container {
            flex: 0.9;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .popup-tag {
            color: #011031;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 11px;
            margin-bottom: 10px;
            opacity: 0.7;
        }

        .popup-title-clean {
            font-size: 26px;
            font-weight: 900;
            color: #011031;
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .popup-desc-clean {
            color: #555;
            line-height: 1.6;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .popup-btn-action {
            background: #011031;
            color: #ffd700 !important;
            padding: 12px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            width: fit-content;
            transition: 0.3s;
        }

        .popup-btn-action:hover {
            transform: translateY(-3px);
            background: #ffd700;
            color: #011031 !important;
        }

        .popup-close-btn {
            position: absolute;
            top: 20px; right: 20px;
            background: white;
            width: 35px; height: 35px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; z-index: 100;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            color: #011031;
        }

        @media (max-width: 768px) {
            .popup-wrapper-clean { flex-direction: column; height: auto; }
            .popup-image-container { height: 200px; }
            .popup-text-container { padding: 30px; }
        }
    </style>
</head>
<body style="padding-top: 70px;">

<header class="navbar-custom">
    <div class="container navbar-container">
        <a href="#" class="logo-area">
            <img src="{{ asset('assets/images/logokadin.jpeg') }}" alt="Logo" class="logo-img">
            <span class="logo-text-nav">KADIN Bengkalis</span>
        </a>

        <nav class="nav-menu">
            <a href="#">Beranda</a>
            <div class="dropdown">
                <a href="">Tentang Kami ▼</a>
                <div class="dropdown-content">
                    <a href="{{ route('tentang_kadin') }}">Tentang Kadin Bengkalis</a>
                    <a href="{{ route('ketua_umum') }}">Ketua Umum</a>
                    <a href="{{ route('struktur_organisasi') }}">Struktur Organisasi</a>
                    <a href="{{ route('peraturan_pedoman') }}">Peraturan dan Pedoman Organisai</a>
                    <a href="{{ route('hymne') }}">Hymne & Mars KADIN</a>
                </div>
            </div>

            <div class="dropdown">
                <a href="#">Layanan ▼</a>
                <div class="dropdown-content">
                    <a href="{{ route('layanan.wikiexport') }}">Wiki Export</a>
                    <a href="{{ route('layanan.apec') }}">APEC Business Travel Card</a>
                    <a href="{{ route('layanan.coo') }}">Certificate of Origin (COO)</a>
                    <a href="{{ route('layanan.mediasi') }}">Lembaga Media Sengketa Bisnis</a>
                    <a href="{{ route('layanan.skkp') }}">Surat Keterangan Kompetensi Perusahaan (SKKP)</a>
                    <a href="#">Konsultasi Pajak & Laporan Keuangan</a>
                    <a href="#">Forum Anggota KADIN Bengkalis</a>
                </div>
            </div>

            <div class="dropdown">
                <a href="#">Media ▼</a>
                <div class="dropdown-content">
                    <a href="{{ route('berita') }}">Berita</a>
                    <a href="{{ route('Galeri') }}">Galeri</a>
                </div>
            </div>

            <div class="dropdown">
                <a href="#">Keanggotaan ▼</a>
                <div class="dropdown-content">
                    <a href="{{ route('keanggotaan') }}" target="_blank">Info Keanggotaan</a>
                </div>
            </div>

            <div class="dropdown">
                <a href="#">Program ▼</a>
                <div class="dropdown-content">
                    <a href="{{ route('program') }}">Program Unggulan</a>
                </div>
            </div>

            <a href="{{ route('kontak') }}">Kontak</a>
            <a href="https://anggota.kadinindonesia.id/" target="_blank" class="daftar-anggota">Daftar Anggota</a>
        </nav>
    </div>
</header>
<section class="hero-section">
    <div class="bg-slideshow">
        <div class="slide active" style="background-image: url('{{ asset('assets/images/bg1.jpeg') }}');"></div>
        <div class="slide" style="background-image: url('{{ asset('assets/images/bg2.jpeg') }}');"></div>
        <div class="slide" style="background-image: url('{{ asset('assets/images/bg3.jpeg') }}');"></div>
    </div>

    <div class="hero-content">
        <div class="hero-line"><h1 class="line-1">KADIN BENGKALIS</h1></div>
        <div class="hero-line"><h2 class="line-2">Penggerak Inovasi</h2></div>
        <div class="hero-line"><h2 class="line-3">Dan Keberlanjutan Usaha</h2></div>
        <a href="#tentang" class="btn-lebih-lanjut">➤ JELAJAHI SEKARANG</a>
    </div>
</section>

<section id="tentang" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <img src="{{ asset('assets/images/ketuakadin.png') }}" class="img-fluid rounded-3 shadow mb-3" alt="Ketua Umum" style="width: 100%; max-width: 300px; height: auto; object-fit: cover;">
                <h4 class="fw-bold mb-0">NAMA KETUA UMUM</h4>
                <p class="text-muted">Ketua Umum Kadin Bengkalis</p>
            </div>
            <div class="col-md-8 px-md-5">
                <h2 class="fw-bold mb-3">Sekilas Tentang Kami</h2>
                <p>KADIN Bengkalis adalah wadah bagi para pengusaha di Kabupaten Bengkalis untuk bersinergi meningkatkan daya saing ekonomi daerah. Kami berkomitmen menjembatani kepentingan dunia usaha dengan pemerintah guna menciptakan iklim investasi yang sehat dan berkelanjutan.</p>
                <a href="{{ route('tentang_kadin') }}" class="btn btn-primary px-4">Selengkapnya</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Layanan Unggulan</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 shadow-sm h-100">
                    <i class="bi bi-briefcase fs-1 text-primary mb-3"></i>
                    <h4>Konsultasi Bisnis</h4>
                    <p>Pendampingan ahli dalam penyusunan strategi dan legalitas usaha.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 shadow-sm h-100">
                    <i class="bi bi-globe fs-1 text-primary mb-3"></i>
                    <h4>Wiki Export</h4>
                    <p>Membantu produk lokal Bengkalis menembus pasar mancanegara.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 shadow-sm h-100">
                    <i class="bi bi-people fs-1 text-primary mb-3"></i>
                    <h4>Jejaring Partner</h4>
                    <p>Koneksi eksklusif dengan ribuan pengusaha di seluruh Riau.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Kabar Terkini</h2>
        <div class="row g-4">
            @foreach($semua_berita as $news)
                <div class="col-md-4">
                    <div class="card news-card shadow-sm h-100">
                        <img src="{{ asset('images/berita/' . $news->gambar) }}" class="card-img-top" alt="Berita">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $news->judul }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($news->ringkasan, 100) }}</p>
                            <a href="{{ url('/berita/'.$news->id) }}" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 border-end border-secondary">
                <h2 class="fw-bold text-warning">VISI</h2>
                <p class="fs-5 italic">"Menjadikan KADIN Bengkalis sebagai pusat pertumbuhan ekonomi kreatif dan pusat kemitraan strategis dunia usaha nasional maupun internasional."</p>
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold text-warning">MISI</h2>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check2-circle text-warning me-2"></i> Meningkatkan kompetensi pengusaha lokal melalui pelatihan.</li>
                    <li><i class="bi bi-check2-circle text-warning me-2"></i> Mempermudah akses permodalan bagi UMKM di Bengkalis.</li>
                    <li><i class="bi bi-check2-circle text-warning me-2"></i> Mendorong digitalisasi industri di seluruh sektor usaha.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Ikuti Sosial Media</h5>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Sitemap</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Ketua Umum</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Kontak Kami</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Info Keanggotaan</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Hubungi Kami</h5>
                <p class="text-white-50 mb-1">Email: organisasi@kadinbks.id</p>
                <p class="text-white-50">Telp: +62 766 12345</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2025 KADIN BENGKALIS. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(isset($popup))
    @php
        $isProgram = ($popup instanceof \App\Models\Program);
        $folder    = $isProgram ? 'program' : 'berita';
        $deskripsi = $isProgram ? $popup->deskripsi : $popup->ringkasan;
        // Menggunakan ID sebagai cadangan jika slug kosong
        $urlDetail = url(($isProgram ? 'program/' : 'berita/') . ($popup->slug ?? $popup->id));
    @endphp

    <div class="modal fade" id="modalAutoPopup" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1090; background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 10px;"></button>
                    
                    <div class="row g-0">
                        <div class="col-md-6">
                            <img src="{{ asset('images/' . $folder . '/' . $popup->gambar) }}" 
                                 onerror="this.src='{{ asset('assets/images/logokadin.jpeg') }}'"
                                 class="w-100 h-100" 
                                 style="object-fit: cover; min-height: 400px;">
                        </div>
                        <div class="col-md-6 p-5 bg-white d-flex flex-column justify-content-center">
                            <h6 class="text-primary fw-bold text-uppercase small mb-2">
                                {{ $isProgram ? 'Program Strategis' : 'Kabar Terkini' }}
                            </h6>
                            <h2 class="fw-bold mb-3" style="color: #011031; line-height: 1.2;">{{ $popup->judul }}</h2>
                            <p class="text-muted mb-4">{{ Str::limit(strip_tags($deskripsi), 160) }}</p>
                            <div class="d-grid">
                                <a href="{{ $urlDetail }}" class="btn btn-primary btn-lg shadow-sm" style="border-radius: 10px;">Lihat Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(isset($popup))
    @php
        $isProgram = ($popup instanceof \App\Models\Program);
        $folder    = $isProgram ? 'program' : 'berita';
        $deskripsi = $isProgram ? $popup->deskripsi : $popup->ringkasan;
        $urlDetail = url(($isProgram ? 'program/' : 'berita/') . ($popup->slug ?? $popup->id));
        $imagePath = asset('images/' . $folder . '/' . $popup->gambar);
    @endphp

    <div class="modal fade" id="autoPopup" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content position-relative">
                
                <div class="popup-close-btn" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>
                </div>

                <div class="popup-wrapper-clean">
                    <div class="popup-image-container">
                        <img src="{{ asset('images/berita/' . $popup->gambar) }}" 
                             onerror="this.src='{{ asset('assets/images/logokadin.jpeg') }}'">
                    </div>

                    <div class="popup-text-container">
                        <div class="popup-tag">📢 Informasi Terbaru</div>
                        <h2 class="popup-title-clean">{{ $popup->judul }}</h2>
                        <div class="popup-desc-clean">
                            {{ Str::limit(strip_tags($popup->ringkasan), 120) }}
                        </div>
                        <a href="{{ $urlDetail }}" class="popup-btn-action">
                            BACA SELENGKAPNYA
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var myModal = new bootstrap.Modal(document.getElementById('autoPopup'));
            setTimeout(function() {
                myModal.show();
            }, 800);
        });
    </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>