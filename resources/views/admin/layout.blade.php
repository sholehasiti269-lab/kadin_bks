<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin KADIN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>

<div class="admin-container">

    <div class="sidebar">
        <div class="logo-box">
            <img src="{{ asset('assets/images/logo.png') }}" class="logo" alt="Logo Kadın">
            <h2>KADIN</h2>
            <p>Bengkalis</p>
        </div>

        <div class="side-menu">
            <a href="{{ route('admin.dashboard') }}" class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.berita.index') }}" class="{{ Request::is('admin/berita*') ? 'active' : '' }}">
                Berita & Media
            </a>

            <a href="{{ route('admin.program.index') }}" class="{{ Request::is('admin/program*') ? 'active' : '' }}">
                Program Kadin
            </a>

            <a href="{{ route('admin.layanan.index') }}" class="{{ Request::is('admin/layanan*') ? 'active' : '' }}">
                Layanan
            </a>
            
            <a href="{{ route('logout') }}" class="logout mt-4"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                ← Keluar
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>

    <div class="main-area">

        <div class="topbar">
            <span class="admin-text">Admin Kadin 👤</span>
        </div>

        <div class="content p-4">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>