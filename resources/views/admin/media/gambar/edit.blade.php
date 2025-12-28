@extends('layouts.admin')
@section('title', 'Edit Gambar')
@section('content')
<div class="container-fluid pt-3">
    
    {{-- HEADER FORMULIR (SESUAIKAN JUDUL) --}}
    <div class="header-content d-flex justify-content-between align-items-center mb-4 p-3 bg-dark text-white rounded shadow-sm">
        <h1 class="h3 mb-0 text-white">🖼️ EDIT GAMBAR ID {{ $id ?? '...' }}</h1>
        {{-- Tombol Kembali --}}
        <a href="{{ route('admin.galeri.gambar.index') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-arrow-left"></i> Batal / Kembali ke Galeri Gambar
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.galeri.gambar.update', $id ?? 1) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="judul">Judul/Keterangan Gambar</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="Foto Kegiatan Lama ID {{ $id ?? '...' }}" required>
                </div>
                {{-- ... (lanjutan form untuk mengganti file) ... --}}
                
                <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="{{ route('admin.galeri.gambar.index') }}" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection