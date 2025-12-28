@extends('layouts.admin')

@section('content')

<div class="container-fluid p-0">
    
    {{-- HEADER BIRU DONGKER --}}
    <div class="row no-gutters mb-4 p-3 bg-kadin-blue text-white shadow-sm">
        <div class="col-12">
            <h4 class="mb-0 font-weight-bold">
                <i class="fas fa-user-edit mr-2"></i> EDIT PROFIL KETUA UMUM
            </h4>
        </div>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-xl-11 col-lg-12">
            
            <a href="{{ route('admin.ketua-umum') }}" class="btn mb-4 btn-kadin-red">
                <i class="fas fa-arrow-left mr-2"></i> Batal / Kembali ke Profil
            </a>
            
            {{-- FORM EDIT DIBUNGKUS DALAM CARD PUTIH --}}
            <div class="card p-5 shadow-lg" style="border-radius: 15px;">
                <form action="{{ route('admin.ketua-umum.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 
                    
                    <div class="row">
                        {{-- KOLOM KIRI: UPLOAD FOTO --}}
                        <div class="col-md-4 text-center border-right mb-4 mb-md-0">
                            <h5 class="text-kadin-blue font-weight-bold mb-4">FOTO PROFIL</h5>
                            
                            {{-- TEMPAT FOTO PROFIL --}}
                            <div class="profile-photo-lg mb-3 mx-auto" style="border: 5px solid #ffcc00;">
                                {{-- Tampilkan foto lama, jika ada. Jika tidak, tampilkan placeholder. --}}
                                @php
                                    $fotoPath = ($dataKetuaUmum && $dataKetuaUmum->foto_path) ? asset($dataKetuaUmum->foto_path) : 'https://via.placeholder.com/200/EEEEEE?text=FOTO';
                                @endphp
                                <img src="{{ $fotoPath }}" id="previewFoto" alt="Foto Profil" class="img-fluid rounded-circle object-fit-cover">
                            </div>

                            {{-- TOMBOL GANTI FOTO PROFIL --}}
                            <label for="foto_profil" class="btn btn-kadin-edit mt-3">
                                <i class="fas fa-camera mr-2"></i> Ganti Foto Profil
                            </label>
                            <input type="file" id="foto_profil" name="foto_profil" style="display: none;" onchange="previewFile(this);">
                            
                            @error('foto_profil')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                            <p class="small text-secondary mt-2">Max 2MB (JPG, PNG, JPEG)</p>

                        </div>

                        {{-- KOLOM KANAN: INPUT DATA --}}
                        <div class="col-md-8 pl-md-5">
                            <h5 class="text-kadin-blue font-weight-bold mb-4">DETAIL INFORMASI</h5>

                            {{-- FIELD NAMA LENGKAP --}}
                            <div class="form-group mb-4">
                                <label class="detail-label-style mb-1" for="nama_lengkap">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control input-kadin-yellow @error('nama_lengkap') is-invalid @enderror" 
                                    value="{{ old('nama_lengkap', $dataKetuaUmum->nama_lengkap ?? '') }}" required>
                                @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- FIELD JABATAN (Readonly) --}}
                            <div class="form-group mb-4">
                                <label class="detail-label-style mb-1" for="jabatan">Jabatan</label>
                                <input type="text" id="jabatan" class="form-control input-kadin-yellow" value="Ketua Umum KADIN Bengkalis" readonly>
                            </div>

                            {{-- FIELD PERIODE JABATAN --}}
                            <div class="form-group mb-4">
                                <label class="detail-label-style mb-1" for="periode">Periode Jabatan <span class="text-danger">*</span></label>
                                <input type="text" name="periode" id="periode" class="form-control input-kadin-yellow @error('periode') is-invalid @enderror" 
                                    value="{{ old('periode', $dataKetuaUmum->periode_jabatan ?? '') }}" placeholder="Contoh: 2022 - 2027" required>
                                @error('periode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- FIELD TEMPAT & TANGGAL LAHIR --}}
                            <div class="form-group mb-4">
                                <label class="detail-label-style mb-1" for="ttl">Tempat & Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="text" name="ttl" id="ttl" class="form-control input-kadin-yellow @error('ttl') is-invalid @enderror" 
                                    value="{{ old('ttl', $dataKetuaUmum->tempat_tanggal_lahir ?? '') }}" required>
                                @error('ttl') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- FIELD PENDIDIKAN TERAKHIR --}}
                            <div class="form-group mb-4">
                                <label class="detail-label-style mb-1" for="pendidikan">Pendidikan Terakhir (Opsional)</label>
                                <input type="text" name="pendidikan" id="pendidikan" class="form-control input-kadin-yellow @error('pendidikan') is-invalid @enderror" 
                                    value="{{ old('pendidikan', $dataKetuaUmum->pendidikan_terakhir ?? '') }}">
                                @error('pendidikan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- FIELD DESKRIPSI DIRI / VISI MISI --}}
                            <div class="form-group mb-4">
                                <label class="detail-label-style mb-1" for="deskripsi">Deskripsi Diri / Visi Misi (Max 500 Karakter)</label>
                                <textarea name="deskripsi" id="deskripsi" class="form-control input-kadin-yellow @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', $dataKetuaUmum->deskripsi_visi_misi ?? '') }}</textarea>
                                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    
                    {{-- TOMBOL SIMPAN PERUBAHAN --}}
                    <div class="text-center mt-5 pt-4 border-top">
                        <button type="submit" class="btn btn-lg btn-dark-kadin">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>

<script>
    function previewFile(input) {
        var file = input.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewFoto').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }
</script>

@endsection