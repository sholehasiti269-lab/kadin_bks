@extends('layouts.admin')

@section('title', 'Tambah Berita Baru')

@section('content')
<div class="container-fluid pt-3">
    
    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> <strong>Gagal!</strong> Mohon periksa kembali:
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="header-content d-flex justify-content-between align-items-center mb-4 p-3 bg-dark text-white rounded shadow-sm">
        <h1 class="h3 mb-0 text-white">✍️ TAMBAH BERITA BARU</h1>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-danger btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            {{-- PERBAIKAN: Pastikan id="uploadForm" untuk script progress bar --}}
            <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf
            
            <div class="form-group">
                <label class="font-weight-bold">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Masukkan judul berita..." required>
            </div>
            <div class="form-group mb-3">

            <div class="form-group">
                <label class="font-weight-bold">Ringkasan (Deskripsi Singkat)</label>
                <textarea name="ringkasan" class="form-control" rows="3" placeholder="Ringkasan singkat untuk halaman depan..." required>{{ old('ringkasan') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group p-3 mb-3" style="background-color: #f8f9fa; border-left: 5px solid #007bff; border-radius: 5px;">
                        <label class="font-weight-bold">📸 Gambar Utama (Thumbnail)</label>
                        <input type="file" name="gambar" class="form-control-file" accept="image/*" required>
                        <small class="text-info d-block mt-1">Wajib diisi. Format: JPG, PNG, JPEG (Maks 2MB).</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group p-3 mb-3" style="background-color: #f1f3f5; border-left: 5px solid #6c757d; border-radius: 5px;">
                        <label class="font-weight-bold">🖼️ Galeri Foto (Opsional)</label>
                        <input type="file" name="gambar_lainnya[]" class="form-control-file" accept="image/*" multiple>
                        <small class="text-muted d-block mt-1">Bisa pilih banyak foto sekaligus untuk dokumentasi.</small>
                    </div>
                </div>
            </div>

            <div class="form-group p-3 mb-3 border rounded">
                <label class="font-weight-bold text-primary">🎥 Video Pendukung (Opsional)</label>
                {{-- PERBAIKAN: Name diubah menjadi 'video' (Single) jika Controller Anda hanya memproses satu video --}}
                <input type="file" name="video" class="form-control-file" accept="video/mp4,video/x-m4v,video/*">
                <small class="text-muted">Maksimal file tergantung server (biasanya 20MB-100MB).</small>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Isi Konten Berita</label>
                <textarea name="konten" class="form-control" rows="10" placeholder="Tulis isi berita lengkap di sini..." required>{{ old('konten') }}</textarea>
            </div>

            {{-- ELEMEN PROGRESS BAR (Muncul otomatis saat klik simpan) --}}
            <div id="progressContainer" style="display:none;" class="mb-3">
                <div class="progress">
                    <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%">0%</div>
                </div>
                <small class="text-muted d-block text-center mt-1">Sedang mengunggah data, mohon tunggu jangan tutup halaman...</small>
            </div>

            <button type="submit" class="btn btn-success btn-lg px-5" id="submitBtn">
                <i class="fas fa-save"></i> Simpan Berita
            </button>
        </form>
        </div>
    </div>
</div>

{{-- SCRIPT UNTUK MENGATASI FILT TERLALU BESAR & PROGRESS BAR --}}
<script>
    document.getElementById('uploadForm').onsubmit = function() {
        var btn = document.getElementById('submitBtn');
        var bar = document.getElementById('progressBar');
        var container = document.getElementById('progressContainer');
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        container.style.display = 'block';

        var width = 0;
        var id = setInterval(frame, 100); // Simulasi progress
        function frame() {
            if (width >= 90) {
                clearInterval(id);
            } else {
                width++;
                bar.style.width = width + '%';
                bar.innerHTML = width + '%';
            }
        }
    };
</script>
@endsection