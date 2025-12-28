@extends('layouts.admin')
@section('title', 'Tambah Video Baru')
@section('content')
<div class="container-fluid pt-3">
    
    {{-- HEADER FORMULIR (SESUAIKAN JUDUL) --}}
    <div class="header-content d-flex justify-content-between align-items-center mb-4 p-3 bg-dark text-white rounded shadow-sm">
        <h1 class="h3 mb-0 text-white">📺 TAMBAH VIDEO GALERI</h1>
        {{-- Tombol Kembali --}}
        <a href="{{ route('admin.galeri.video.index') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-arrow-left"></i> Batal / Kembali ke Galeri Video
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.galeri.video.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="judul">Judul Video</label>
                    <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul video..." required>
                </div>
                <div class="form-group">
                    <label for="link_youtube">Link Video Youtube</label>
                    <input type="url" class="form-control" id="link_youtube" name="link_youtube" placeholder="Contoh: https://www.youtube.com/watch?v=xxxxxxxx" required>
                    <small class="form-text text-muted">Masukkan link URL lengkap dari Youtube.</small>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Singkat (Opsional)</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success mt-3"><i class="fas fa-upload"></i> Simpan Video</button>
                <a href="{{ route('admin.galeri.video.index') }}" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection