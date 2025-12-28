<nav class="navbar navbar-expand-lg fixed-top navbar-custom">
    <div class="container navbar-container">

        <!-- LOGO -->
        <a class="navbar-brand logo-area d-flex align-items-center" href="{{ route('landing') }}">
            <img src="{{ asset('assets/images/logokadin.jpeg') }}" alt="Logo KADIN" class="logo-img">
            <span class="ms-2 logo-text-nav">KADIN Bengkalis</span>
        </a>

        <!-- TOGGLER MOBILE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <nav class="nav-menu">

                <a href="{{ route('landing') }}">Beranda</a>

                <div class="dropdown">
                    <a href="#">Tentang Kami ▼</a>
                    <div class="dropdown-content">
                        <div class="dropdown-content">
                        <a href="{{ route('tentang_kadin') }}">Tentang Kadin Bengkalis</a>
                        <a href="{{ route('ketua_umum') }}">Ketua Umum</a>
                        <a href="{{ route('struktur_organisasi') }}">Struktur Organisasi</a>
                        <a href="{{ route('peraturan_pedoman') }}">Peraturan dan Pedoman Organisasi</a>
                        <a href="{{ route('hymne') }}">Hymne & Mars KADIN</a>
                        </div>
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
                        <a href="{{ route('layanan.pajak') }}">Konsultasi Pajak & Laporan Keuangan</a>
                        <a href="{{ route('layanan.forum') }}">Forum Anggota KADIN Bengkalis</a>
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
                    <a href="{{ route('keanggotaan') }}">Keanggotaan</a>
                    <div class="dropdown-content">
                        <a href="{{ route('keanggotaan') }}">Info Keanggotaan</a>
                    </div>
                </div>

                <div class="dropdown">
                    <a href="#">Program</a>
                    <div class="dropdown-content">
                        <a href="{{ route('program') }}">Program</a>
                    </div>
                </div>

                <a href="{{ route('kontak') }}">Kontak</a>

                <a href="https://anggota.kadinindonesia.id/"
                   target="_blank"
                   class="daftar-anggota">
                   Daftar Anggota
                </a>

            </nav>
        </div>
    </div>
</nav> 