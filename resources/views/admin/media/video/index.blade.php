@extends('layouts.admin')

@section('title', 'Manajemen Galeri Video')

@section('content')
<div class="container-fluid pt-3">
    
    {{-- HEADER DAFTAR (BIRU DONGKER) --}}
    <div class="header-content d-flex justify-content-between align-items-center mb-4 p-3 bg-dark text-white rounded shadow-sm">
        <h1 class="h3 mb-0 text-white">📺 MANAJEMEN GALERI VIDEO</h1>
        <a href="{{ route('admin.galeri.video.create') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Video Baru
        </a>
    </div>

    {{-- TOMBOL KEMBALI KE DASHBOARD (TAMBAHAN) --}}
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-icon-split btn-sm">
            <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
            <span class="text">Kembali ke Dashboard</span>
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}</div>
    @endif

    <div class="row">
        
        {{-- CARD VIDEO DUMMY 1 --}}
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-left-danger">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen></iframe>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Video Pelatihan SDM 2025</h5>
                    <p class="card-text text-muted small">Diunggah: 2025-12-12</p>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.galeri.video.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('admin.galeri.video.destroy', 1) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus video ini?')"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> {{-- Akhir Row --}}
</div>
@endsection