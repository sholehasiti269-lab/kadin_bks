@extends('layouts.main')

@section('content')
<div class="container" style="margin-top:120px;">
    <h1>Hymne & Mars KADIN</h1>
</div>
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himne & Mars</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">

<!-- ================= NAVBAR ================= -->
<nav class="bg-[#001f3f] text-white py-4 px-8 flex justify-between items-center sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <img src="{{ asset('images/logokadin.jpeg') }}" class="h-10">
        <span class="font-bold uppercase tracking-wider text-sm">
            Kadin Kabupaten Bengkalis
        </span>
    </div>

    <div class="hidden md:flex gap-6 text-xs uppercase font-medium">
        <a href="#" class="hover:text-yellow-400">Beranda</a>
        <a href="#" class="hover:text-yellow-400">Tentang Kami</a>
        <a href="#" class="text-yellow-400">Media</a>
        <a href="#" class="hover:text-yellow-400">Program</a>
        <a href="#" class="hover:text-yellow-400">Keanggotaan</a>
    </div>

    <a href="#" class="bg-yellow-500 text-blue-900 px-4 py-2 rounded font-bold text-xs uppercase">
        Daftar Anggota
    </a>
</nav>

<!-- ================= HEADER ================= -->
<section class="relative h-[420px] overflow-hidden flex items-center justify-center">

    <!-- Background Image -->
    <img src="{{ asset('assets/images/bg3.jpeg') }}"
         class="absolute inset-0 w-full h-full object-cover">

   <!-- Card Tengah (LEBIH DITURUNKAN) -->
<div class="relative z-10 bg-white rounded-2xl shadow-2xl
            px-28 py-14
            text-center
            translate-y-40
            max-w-3xl w-full mx-4">

    <h1 class="text-3xl md:text-4xl font-bold text-blue-900">
        Kabar Kadin Bengkalis
    </h1>
    </div>

</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-white border-t pt-16 pb-8 px-8">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-20">

        <div>
            <h2 class="font-bold text-blue-900 text-lg">
                Kadin Kota Bengkalis
            </h2>
            <p class="text-xs text-gray-500 mb-6">
                Kamar Dagang dan Industri Indonesia
            </p>

            <div class="text-sm text-gray-600 space-y-2">
                <p>Jl. Diponegoro No. 127, Kota Bengkalis</p>
                <p class="text-blue-600">admin@kadinkotabengkalis.org</p>
                <p>081212345683</p>
            </div>

            <div class="flex gap-4 mt-6 text-xl text-gray-700">
                <i class="fab fa-instagram"></i>
                <i class="fab fa-facebook"></i>
                <i class="fab fa-twitter"></i>
            </div>
        </div>

        <div>
            <h3 class="font-bold border-b-2 border-yellow-500 inline-block mb-4">
                Dataweb
            </h3>

            <ul class="text-sm text-blue-700 space-y-2">
                <li><a href="#">Aceh Tamiang</a></li>
                <li><a href="#">Agats</a></li>
                <li><a href="#">Arso</a></li>
                <li><a href="#">Bajawa</a></li>
                <li><a href="#">Bengkayang</a></li>
                <li><a href="#">Lihat Lainnya</a></li>
            </ul>
        </div>

    </div>

    <div class="mt-20 text-center text-[10px] text-white bg-[#001f3f] py-4 -mx-8 -mb-8 uppercase tracking-widest">
        © 2025 Kadin Riau. All Rights Reserved.
    </div>
</footer>

</body>
</html>            