@extends('layouts.admin')

@section('content')

<div class="container-fluid p-0">
    
    {{-- HEADER BARU --}}
    <div class="row no-gutters mb-4 p-3 bg-kadin-blue text-white shadow-sm">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 font-weight-bold">
                <i class="fas fa-user-tie mr-2"></i> PROFIL KETUA UMUM
            </h4>
            
            {{-- TOMBOL EDIT DI HEADER --}}
            <a href="{{ route('admin.ketua-umum.edit') }}" class="btn btn-kadin-edit">
                <i class="fas fa-edit mr-2"></i> Edit Profil
            </a>
        </div>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-xl-11 mx-auto"> 
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('admin.dashboard') }}" class="btn mb-4 btn-kadin-red">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>

            {{-- ALERT SUKSES (Jika ada) --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card p-5 shadow-lg mb-5" style="border-radius: 15px;">
                <div class="row">
                    
                    {{-- KOLOM KIRI: FOTO PROFIL & JABATAN --}}
                    <div class="col-md-4 text-center border-right">
                        
                        {{-- FOTO PROFIL --}}
                        <div class="profile-photo-lg mb-3 mx-auto" style="border: 5px solid #ffcc00;">
                            {{-- Tampilkan foto jika ada, jika tidak, tampilkan placeholder --}}
                            @if ($dataKetuaUmum && $dataKetuaUmum->foto_path)
                                <img src="{{ asset($dataKetuaUmum->foto_path) }}" alt="Foto Ketua Umum" class="img-fluid rounded-circle object-fit-cover">
                            @else
                                <i class="fas fa-user-circle fa-8x profile-icon-color" style="color:#031a44;"></i> 
                            @endif
                        </div>

                        <h3 class="mt-3 text-kadin-blue font-weight-bold">
                            {{ $dataKetuaUmum->nama_lengkap ?? 'NAMA KETUA UMUM' }}
                        </h3> 
                        <p class="text-secondary small jabatan-text-style pb-3">
                            KETUA UMUM KADIN BENGKALIS
                        </p>

                        <p class="font-weight-bold text-kadin-blue">
                            Periode: {{ $dataKetuaUmum->periode_jabatan ?? '20XX - 20XX' }}
                        </p>
                        
                    </div>

                    {{-- KOLOM KANAN: DETAIL & DESKRIPSI --}}
                    <div class="col-md-8 pl-5">
                        
                        {{-- BLOK DESKRIPSI / VISI MISI --}}
                        <h5 class="text-dark mb-3 font-weight-bold text-kadin-blue">
                            <i class="fas fa-bullseye mr-2"></i> DESKRIPSI / VISI & MISI
                        </h5>
                        <div class="description-box-white mb-4 shadow-sm" style="border-left: 5px solid #031a44;"> 
                            <p class="text-dark mb-0">
                                {{ $dataKetuaUmum->deskripsi_visi_misi ?? 'Masukkan deskripsi singkat tentang profil atau visi misi Ketua Umum KADIN Bengkalis di halaman edit.' }}
                            </p>
                        </div>
                        
                        {{-- DETAIL PRIBADI --}}
                        <h5 class="text-dark mb-3 font-weight-bold text-kadin-blue">
                            <i class="fas fa-id-card-alt mr-2"></i> DETAIL PRIBADI
                        </h5>
                        
                        {{-- Tempat & Tanggal Lahir --}}
                        <div class="detail-box-light-yellow">
                            <p class="detail-label-style mb-1">TEMPAT DAN TANGGAL LAHIR</p>
                            <p class="h5 mb-0 text-dark">{{ $dataKetuaUmum->tempat_tanggal_lahir ?? 'Data belum diisi' }}</p>
                        </div>

                        {{-- Pendidikan --}}
                        <div class="detail-box-light-yellow">
                            <p class="detail-label-style mb-1">PENDIDIKAN TERAKHIR</p>
                            <p class="h5 mb-0 text-dark">{{ $dataKetuaUmum->pendidikan_terakhir ?? 'Data belum diisi' }}</p>
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

@endsection