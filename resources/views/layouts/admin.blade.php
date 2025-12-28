<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin KADIN Bengkalis</title>

    {{-- Link Bootstrap, CSS, dan Font Awesome --}}
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> 
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> 

    <style>
        /* Tambahan CSS kecil untuk rotasi panah */
        .arrow { transition: transform 0.3s; }
        .rotate { transform: rotate(180deg); }
        .active-item { color: #ffc107 !important; font-weight: bold; }
    </style>
</head>
<body>

<header class="topbar">
    <div class="logo-header">
    </div>
    <div class="admin-name">
        Admin Kadin <i class="fa fa-user-circle"></i>
    </div>
</header>

<div class="layout">
    <aside class="sidebar">

        <div class="profile-section text-center">
            <div class="profile-circle mb-2">
                <img src="{{ asset('assets/images/logo.png') }}" alt="KADIN User" width="80">
            </div>
            <h4>KADIN</h4>
            <p>KABUPATEN BENGKALIS</p>
        </div>

        <nav class="menu">

            {{-- 1. DASHBOARD --}}
            <div class="menu-item {{ request()->is('admin/dashboard') ? 'current' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa fa-gauge-high"></i> <span class="ml-2">Dashboard</span> 
                </a>
            </div>

            {{-- 2. TENTANG KAMI --}}
            @php
                $isTentangKamiActive = request()->is('admin/kelola-ketua*') || request()->is('admin/kelola-struktur*') || request()->is('admin/kelola-peraturan*');
            @endphp
            
            <div class="menu-item has-submenu {{ $isTentangKamiActive ? 'active' : '' }}">
                <a href="#" class="parent-link d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-circle-info"></i> Tentang Kami</span>
                    <i class="fa fa-chevron-down arrow {{ $isTentangKamiActive ? 'rotate' : '' }}"></i>
                </a>

                <div class="submenu" style="display: {{ $isTentangKamiActive ? 'block' : 'none' }};">
                    <a href="{{ route('admin.ketua-umum') }}"
                    class="submenu-item {{ request()->is('admin/kelola-ketua*') ? 'active-item' : '' }}">
                        Ketua Umum
                    </a>

                    <a href="{{ route('admin.struktur-organisasi') }}"
                    class="submenu-item {{ request()->is('admin/kelola-struktur*') ? 'active-item' : '' }}">
                        Struktur Organisasi
                    </a>

                    <a href="{{ route('admin.peraturan-pedoman') }}"
                    class="submenu-item {{ request()->is('admin/kelola-peraturan*') ? 'active-item' : '' }}">
                        Peraturan & Pedoman
                    </a>
                </div>
            </div>

            {{-- 3. BERITA & MEDIA --}}
            @php
                $isBeritaActive = request()->is('admin/berita*') || request()->is('admin/galeri*');
            @endphp
            <div class="menu-item has-submenu {{ $isBeritaActive ? 'active' : '' }}">
                <a href="#" class="parent-link d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-newspaper"></i> Berita & Media</span>
                    <i class="fa fa-chevron-down arrow {{ $isBeritaActive ? 'rotate' : '' }}"></i>
                </a>

                <div class="submenu" style="display: {{ $isBeritaActive ? 'block' : 'none' }};">
                    {{-- Link ke Resource Berita --}}
                    <a href="{{ route('admin.berita.index') }}" class="submenu-item {{ request()->is('admin/berita*') ? 'active-item' : '' }}"> Berita </a>
                    
                    {{-- Link ke Galeri --}}
                    <a href="{{ route('admin.galeri-gambar.index') }}" class="submenu-item {{ request()->is('admin/galeri-gambar*') ? 'active-item' : '' }}"> Galeri Gambar </a>
                    <a href="{{ route('admin.galeri-video.index') }}" class="submenu-item {{ request()->is('admin/galeri-video*') ? 'active-item' : '' }}"> Video </a>
                </div>
            </div>

            {{-- 4. PROGRAM KADIN --}}
            <div class="menu-item {{ request()->is('admin/program*') ? 'current' : '' }}">
                <a href="{{ route('admin.program.index') }}">
                    <i class="fa fa-briefcase"></i> <span class="ml-2">Program Kadin</span>
                </a>
            </div>
        </nav>

        <a class="logout-link keluar-link mt-auto"
            href="#"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fa fa-arrow-left"></i> Keluar
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>

    </aside>

    <main class="content" role="main">
        @yield('content') 
    </main>
</div>

{{-- Script for Submenu Toggle --}}
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.has-submenu .parent-link').forEach(menu => {
    menu.addEventListener('click', function(e) {
        e.preventDefault();

        let parent = this.parentElement;
        let submenu = parent.querySelector('.submenu');
        let arrow = parent.querySelector('.arrow');

        // Toggle submenu visibility
        if (submenu.style.display === 'block') {
            submenu.style.display = 'none';
            arrow.classList.remove('rotate');
            parent.classList.remove('active');
        } else {
            submenu.style.display = 'block';
            arrow.classList.add('rotate');
            parent.classList.add('active');
        }
    });
});
</script>

</body>
</html>