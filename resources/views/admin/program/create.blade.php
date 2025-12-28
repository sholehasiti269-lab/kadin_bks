@extends('layouts.admin')

@section('title')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.program.index') }}" class="text-muted">Program</a></li>
                    <li class="breadcrumb-item active text-primary font-weight-bold" aria-current="page">Tambah Program</li>
                </ol>
            </nav>
            <h2 class="h4 font-weight-bold text-dark">Formulir Program Baru</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Informasi Utama Program</h6>
                        <span class="badge badge-soft-primary px-3 py-2">Lengkapi Data</span>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('admin.program.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group mb-4">
                                    <label class="text-dark font-weight-600">Judul Program <span class="text-danger">*</span></label>
                                    <input type="text" name="judul" class="form-control form-control-lg border-light-gray" 
                                           placeholder="Masukkan judul program yang jelas" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label class="text-dark font-weight-600">Kategori</label>
                                            <select name="kategori" class="form-control border-light-gray">
                                                <option value="">Pilih Kategori</option>
                                                <option value="UMKM">UMKM</option>
                                                <option value="Vokasi">Ekspor</option>
                                                <option value="Digital">Pariwisata</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label class="text-dark font-weight-600">Tanggal Pelaksanaan</label>
                                            <input type="date" name="tanggal" class="form-control border-light-gray" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="text-dark font-weight-600">Deskripsi Program <span class="text-danger">*</span></label>
                                    <textarea name="deskripsi" rows="10" class="form-control border-light-gray p-3" 
                                              placeholder="Tuliskan rincian program secara mendalam di sini..." required></textarea>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="form-group mb-4">
                                    <label class="text-dark font-weight-600">Foto Utama Program</label>
                                    <div class="image-upload-wrapper">
                                        <div class="image-preview mb-3" id="previewBox">
                                            <div class="text-center p-5 text-muted">
                                                <i class="fa fa-image fa-3x mb-2 opacity-50"></i>
                                                <p class="small mb-0">Belum ada foto dipilih</p>
                                            </div>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" name="gambar" class="custom-file-input" id="programImage" accept="image/*" onchange="previewImage(event)">
                                            <label class="custom-file-label border-light-gray" for="programImage">Pilih File...</label>
                                        </div>
                                        <small class="form-text text-muted mt-2">
                                            <i class="fa fa-info-circle mr-1"></i> Rekomendasi ukuran 1200 x 630 px (Maks 2MB)
                                        </small>
                                    </div>
                                </div>

                                <div class="alert alert-light border-0 small text-muted p-3" style="border-radius: 8px; background: #f8f9fa;">
                                    <strong>Catatan:</strong> Pastikan konten tidak melanggar hak cipta dan menggunakan bahasa Indonesia yang baik dan benar.
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end align-items-center">
                            <a href="{{ route('admin.program.index') }}" class="btn btn-link text-muted mr-3 font-weight-bold">Batalkan</a>
                            <button type="submit" class="btn btn-primary px-5 py-2 font-weight-bold shadow-sm" style="border-radius: 6px; background: #0d2142; border: none;">
                                <i class="fa fa-save mr-2"></i> Simpan Program
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f4f6f9; }
    .font-weight-600 { font-weight: 600; }
    .border-light-gray { border: 1px solid #e0e0e0 !important; border-radius: 6px !important; }
    .form-control:focus { border-color: #0d2142 !important; box-shadow: 0 0 0 0.2rem rgba(13, 33, 66, 0.05); }
    
    .image-preview {
        width: 100%;
        min-height: 250px;
        background: #fbfbfb;
        border: 2px dashed #e0e0e0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .badge-soft-primary { background-color: rgba(13, 33, 66, 0.1); color: #0d2142; }
</style>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('previewBox');
            output.innerHTML = '<img src="' + reader.result + '" class="img-fluid">';
        };
        reader.readAsDataURL(event.target.files[0]);
        // Update label
        var fileName = event.target.files[0].name;
        var label = document.querySelector('.custom-file-label');
        label.innerText = fileName;
    }
</script>
@endsection