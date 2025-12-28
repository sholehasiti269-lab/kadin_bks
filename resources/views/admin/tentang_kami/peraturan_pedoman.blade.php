@extends('layouts.admin')

@section('content')

<div class="container-fluid p-0">

    {{-- HEADER BIRU KADIN --}}
    <div class="row no-gutters mb-4 p-3 bg-kadin-blue text-white shadow-sm">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 font-weight-bold">
                <i class="fas fa-file-alt mr-2"></i> PERATURAN & PEDOMAN ORGANISASI
            </h4>
            {{-- Tombol Tambah Dokumen --}}
            <button class="btn btn-kadin-edit" data-toggle="modal" data-target="#modalTambahDokumen">
                <i class="fas fa-upload mr-2"></i> Tambah Dokumen Baru
            </button>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-11 mx-auto"> 

            {{-- Tombol Kembali --}}
            <a href="{{ route('admin.dashboard') }}" class="btn mb-4 btn-kadin-red">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
            
            {{-- ALERT (Success/Error) --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card p-4 shadow-lg mb-5" style="border-radius: 15px;">
                
                <h5 class="text-kadin-blue font-weight-bold mb-4">DAFTAR DOKUMEN REGULASI</h5>
                
                {{-- TABEL RESPONSIVE --}}
                <div class="table-responsive">
                    <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-kadin-yellow text-kadin-blue">
                            <tr>
                                <th>#</th>
                                <th>Judul Dokumen</th>
                                <th>Jenis</th>
                                <th>Ukuran File</th>
                                <th>Tanggal Upload</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dokumen as $index => $doc)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="font-weight-bold">{{ $doc->judul }}</td>
                                <td>{{ $doc->jenis }}</td>
                                {{-- Menampilkan ukuran file (diasumsikan sudah dalam bytes, dikonversi ke KB) --}}
                                <td>{{ number_format($doc->file_size / 1024, 0) }} KB</td> 
                                <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('Y-m-d') }}</td>
                                <td>
                                    {{-- Tombol Lihat --}}
                                    <a href="{{ asset($doc->file_path) }}" target="_blank" class="btn btn-sm btn-info text-white mr-1" title="Lihat Dokumen">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.dokumen.destroy', $doc->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-kadin-red mx-1" title="Hapus Dokumen" onclick="return confirm('Apakah Anda yakin ingin menghapus dokumen: {{ $doc->judul }}?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada dokumen Peraturan atau Pedoman yang diunggah.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH DOKUMEN (CREATE) --}}
@include('admin.tentang_kami.partials.modal_dokumen')

@endsection