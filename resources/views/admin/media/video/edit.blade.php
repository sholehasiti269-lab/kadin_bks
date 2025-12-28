@extends('layouts.admin')
@section('title', 'Edit Video')
@section('content')
<div class="container-fluid pt-3">
    
    {{-- HEADER FORMULIR (SESUAIKAN JUDUL) --}}
    <div class="header-content d-flex justify-content-between align-items-center mb-4 p-3 bg-dark text-white rounded shadow-sm">
        <h1 class="h3 mb-0 text-white">📺 EDIT VIDEO ID {{ $id ?? '...' }}</h1>
        {{-- Tombol Kembali --}}
        <a href="{{ route('admin.galeri.video.index') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-arrow-left"></i> Batal / Kembali ke Galeri Video
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.galeri.video.update', $id ?? 1) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="judul">Judul Video</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="Video Kegiatan Lama ID {{ $id ?? '...' }}" required>
                </div>
                {{-- ... (lanjutan form untuk link youtube, dll) ... --}}

                <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="{{ route('admin.galeri.video.index') }}" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection