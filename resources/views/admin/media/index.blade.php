@extends('layouts.admin') {{-- Pastikan nama layout ini benar --}}

@section('title', 'Manajemen Media')

@section('content')
<div class="container-fluid pt-3">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">📸🎥 Manajemen Media (Gambar & Video)</h1>
        <a href="{{ route('admin.media.create') }}" class="d-none d-sm-inline-block btn btn-success shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Media Baru
        </a>
    </div>

    {{-- ALERT PESAN SUKSES/ERROR --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <div class="row">
        
        {{-- CARD MEDIA DUMMY (GAMBAR) --}}
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-left-success">
                <img src="https://via.placeholder.com/400x250?text=Media+Gambar+1" class="card-img-top" alt="Gambar Media">
                <div class="card-body">
                    <span class="badge badge-success mb-2"><i class="fas fa-image"></i> Gambar</span>
                    <h5 class="card-title">Foto Rapat Koordinasi</h5>
                    <p class="card-text text-muted small">Diunggah: 2025-12-14</p>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.media.edit', 1) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('admin.media.destroy', 1) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus media ini?')"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD MEDIA DUMMY (VIDEO) --}}
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-left-danger">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen></iframe>
                </div>
                <div class="card-body">
                    <span class="badge badge-danger mb-2"><i class="fas fa-video"></i> Video</span>
                    <h5 class="card-title">Video Pelatihan SDM</h5>
                    <p class="card-text text-muted small">Diunggah: 2025-12-12</p>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.media.edit', 2) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('admin.media.destroy', 2) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus media ini?')"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </div> {{-- Akhir Row --}}

</div>
@endsection