@extends('layouts.admin')

@section('title', 'Daftar Program KADIN')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="h4 font-weight-bold text-dark m-0">Manajemen Program</h2>
            <p class="text-muted small">Kelola semua program yang diterbitkan ke publik.</p>
        </div>
        <a href="{{ route('admin.program.create') }}" class="btn btn-primary px-4 shadow-sm" style="background: #0d2142; border: none; border-radius: 8px; font-weight: 600;">
            <i class="fa fa-plus mr-2"></i> Tambah Program Baru
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 px-4 py-3">Banner</th>
                            <th class="border-0 py-3">Judul Program</th>
                            <th class="border-0 py-3">Kategori</th>
                            <th class="border-0 py-3 text-center">Status Pop-up</th>
                            <th class="border-0 py-3">Dibuat Pada</th>
                            <th class="border-0 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semua_program as $item)
                        <tr>
                            <td class="px-4">
                                @if($item->gambar)
                                    <img src="{{ asset('images/program/' . $item->gambar) }}" class="rounded shadow-sm" style="width: 80px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded text-white text-center d-flex align-items-center justify-content-center" style="width: 80px; height: 50px; font-size: 10px;">No Image</div>
                                @endif
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $item->judul }}</div>
                                <small class="text-muted">{{ Str::limit(strip_tags($item->deskripsi), 40) }}</small>
                            </td>
                            <td>
                                <span class="badge badge-soft-primary px-3 py-2" style="background: #eef2ff; color: #0d2142;">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" 
                                           class="custom-control-input btn-toggle-popup-program" 
                                           id="swProg{{ $item->id }}" 
                                           data-id="{{ $item->id }}"
                                           {{ $item->is_popup ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="swProg{{ $item->id }}"></label>
                                </div>
                                <small class="text-muted d-block">Tampilkan Pop-up</small>
                            </td>
                            <td class="text-muted small">
                                {{ $item->created_at->format('d M Y') }}
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('admin.program.edit', $item->id) }}" class="btn btn-sm btn-light text-primary mx-1 shadow-sm"><i class="fa fa-edit"></i></a>
                                    <form action="{{ route('admin.program.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger mx-1 shadow-sm" onclick="return confirm('Hapus program?')"><i class="fa fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-5">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Pastikan menggunakan class yang benar sesuai input checkbox Anda
    $('.btn-toggle-popup-program').on('change', function() {
        const id = $(this).data('id');
        const is_checked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            // URL ini harus sama persis dengan yang ada di web.php
            url: "{{ url('admin/program') }}/" + id + "/toggle-popup",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                is_popup: is_checked
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                    timer: 1000,
                    showConfirmButton: false
                }).then(() => { 
                    location.reload(); // Refresh halaman agar database sinkron
                });
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('Gagal menyambung ke server. Periksa kembali Route di web.php.');
            }
        });
    });
});
</script>

<style>
    .table thead th { font-size: 0.85rem; text-transform: uppercase; color: #6c757d; }
    .badge-soft-primary { font-weight: 600; border-radius: 6px; }
    .custom-switch .custom-control-label { cursor: pointer; }
</style>
@endsection