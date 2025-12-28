@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
<div class="container-fluid pt-3">
    
    {{-- HEADER FORMULIR (SESUAIKAN JUDUL) --}}
    <div class="header-content d-flex justify-content-between align-items-center mb-4 p-3 bg-dark text-white rounded shadow-sm">
        {{-- $id didapat dari BeritaController@edit($id) --}}
        <h1 class="h3 mb-0 text-white">📝 EDIT BERITA ID {{ $id ?? '...' }}</h1> 
        {{-- Tombol Kembali --}}
        <a href="{{ route('admin.berita.index') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-arrow-left"></i> Batal / Kembali ke Daftar Berita
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            
            <form action="{{ route('admin.berita.update', $id ?? 1) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 
                
                <div class="form-group">
                    <label for="judul">Judul Berita</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="Judul Berita ID {{ $id ?? '...' }}" required>
                </div>

                {{-- ... (lanjutan form seperti edit gambar, isi berita) ... --}}

                <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection