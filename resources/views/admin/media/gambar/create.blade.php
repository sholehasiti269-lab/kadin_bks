@extends('layouts.admin')
@section('title', 'Tambah Gambar Baru')
@section('content')
<div class="container-fluid pt-3">
    
    {{-- HEADER FORMULIR (SESUAIKAN JUDUL) --}}
    <div class="header-content d-flex justify-content-between align-items-center mb-4 p-3 bg-dark text-white rounded shadow-sm">
        <h1 class="h3 mb-0 text-white">🖼️ TAMBAH GAMBAR GALERI</h1>
        {{-- Tombol Kembali --}}
        <a href="{{ route('admin.galeri.gambar.index') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-arrow-left"></i> Batal / Kembali ke Galeri Gambar
        </a>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.galeri.gambar.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="judul">Judul/Keterangan Gambar</label>
                    <input type="text" class="form-control" id="judul" name="judul" required>
                </div>
                <div class="form-group">
                    <label for="gambar">File Gambar</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="gambar" name="gambar" required>
                        <label class="custom-file-label" for="gambar">Pilih file gambar</label>
                    </div>
                    <small class="form-text text-muted">Format: JPG, PNG. Max: 5MB.</small>
                </div>
                <button type="submit" class="btn btn-success mt-3"><i class="fas fa-upload"></i> Upload Gambar</button>
                <a href="{{ route('admin.galeri.gambar.index') }}" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection