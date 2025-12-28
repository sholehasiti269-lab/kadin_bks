@extends('layouts.admin')

@section('content')

<div class="container-fluid p-0">

    {{-- HEADER BARU (Konsisten dengan Ketua Umum) --}}
    <div class="row no-gutters mb-4 p-3 bg-kadin-blue text-white shadow-sm">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 font-weight-bold">
                <i class="fas fa-sitemap mr-2"></i> STRUKTUR ORGANISASI
            </h4>

            {{-- TOMBOL TAMBAH ANGGOTA (Aksi utama di halaman index) --}}
            <button class="btn btn-kadin-edit" data-toggle="modal" data-target="#modalTambahAnggota">
                <i class="fas fa-user-plus mr-2"></i> Tambah Anggota
            </button>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-11 mx-auto">

            {{-- Tombol Kembali --}}
            <a href="{{ route('admin.dashboard') }}" class="btn mb-4 btn-kadin-red">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>

            <div class="card p-4 shadow-lg mb-5" style="border-radius: 15px;">

                {{-- NAVIGASI TAB KADIN --}}
                <ul class="nav nav-tabs nav-kadin mb-4" id="StrukturTabs" role="tablist">
                    <li class="nav-item">
                        {{-- Tab 1: DEWAN PENASIHAT & PERTIMBANGAN --}}
                        <a class="nav-link active" id="penasihat-tab" data-toggle="tab" href="#penasihat" role="tab">
                            DEWAN PENASIHAT & PERTIMBANGAN
                        </a>
                    </li>
                    <li class="nav-item">
                        {{-- Tab 2: DEWAN PENGURUS & KOMITE --}}
                        <a class="nav-link" id="pengurus-tab" data-toggle="tab" href="#pengurus" role="tab">
                            BADAN PENGURUS HARIAN & KOMITE
                        </a>
                    </li>
                </ul>

                {{-- TAB CONTENT --}}
                <div class="tab-content" id="StrukturTabsContent">

                    {{-- TAB 1: DEWAN PENASIHAT & PERTIMBANGAN --}}
                    <div class="tab-pane fade show active" id="penasihat" role="tabpanel" aria-labelledby="penasihat-tab">
                        
                        <h5 class="text-kadin-blue mb-3 font-weight-bold">DEWAN PENASIHAT</h5>
                        <div class="anggota-grid">
                            {{-- Anggota Dewan Penasihat (Contoh) --}}
                            @include('admin.components.anggota_card', ['nama' => 'Nama Penasihat A', 'jabatan' => 'Ketua Dewan Penasihat', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'Nama Penasihat B', 'jabatan' => 'Anggota Dewan Penasihat', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'Nama Penasihat C', 'jabatan' => 'Anggota Dewan Penasihat', 'foto_url' => null])
                        </div>

                        <h5 class="text-kadin-blue my-4 font-weight-bold border-top pt-4">DEWAN PERTIMBANGAN</h5>
                        <div class="anggota-grid">
                            {{-- Anggota Dewan Pertimbangan (Contoh) --}}
                            @include('admin.components.anggota_card', ['nama' => 'Nama Pertimbangan A', 'jabatan' => 'Ketua Dewan Pertimbangan', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'Nama Pertimbangan B', 'jabatan' => 'Anggota Dewan Pertimbangan', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'Nama Pertimbangan C', 'jabatan' => 'Anggota Dewan Pertimbangan', 'foto_url' => null])
                        </div>
                    </div>

                    {{-- TAB 2: DEWAN PENGURUS & KOMITE --}}
                    <div class="tab-pane fade" id="pengurus" role="tabpanel" aria-labelledby="pengurus-tab">
                        <h5 class="text-kadin-blue mb-3 font-weight-bold">BADAN PENGURUS HARIAN</h5>
                        <div class="anggota-grid">
                            {{-- Anggota Dewan Pengurus (Contoh) --}}
                            @include('admin.components.anggota_card', ['nama' => 'Nama Bendahara', 'jabatan' => 'Bendahara Umum', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'Nama Sekretaris', 'jabatan' => 'Sekretaris Umum', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'Nama Wakil A', 'jabatan' => 'Wakil Ketua Bidang A', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'Nama Wakil B', 'jabatan' => 'Wakil Ketua Bidang B', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'Nama Wakil C', 'jabatan' => 'Wakil Ketua Bidang C', 'foto_url' => null])
                        </div>

                        <h5 class="text-kadin-blue my-4 font-weight-bold border-top pt-4">WAKIL KETUA UMUM KOORDINATOR</h5>
                        <div class="anggota-grid">
                            {{-- Wakil Ketua Umum Koordinator (Contoh) --}}
                            @include('admin.components.anggota_card', ['nama' => 'WKUK A', 'jabatan' => 'Wakil Ketua Umum Koordinator A', 'foto_url' => null])
                            @include('admin.components.anggota_card', ['nama' => 'WKUK B', 'jabatan' => 'Wakil Ketua Umum Koordinator B', 'foto_url' => null])
                        </div>
                        
                        <h5 class="text-kadin-blue my-4 font-weight-bold border-top pt-4">KOMITE TETAP</h5>
                        <div class="anggota-grid">
                            {{-- Komite Tetap (Contoh) --}}
                            @include('admin.components.anggota_card', ['nama' => 'Kantap Perdagangan', 'jabatan' => 'Komite Tetap Perdagangan', 'foto_url' => null])
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH ANGGOTA (Halaman ini menggunakan modal di partials/modal_tambah_anggota.blade.php) --}}
@include('admin.tentang_kami.partials.modal_tambah_anggota')

@endsection