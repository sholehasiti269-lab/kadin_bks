@extends('layouts.admin')

@section('title', 'Manajemen Berita')

@section('content')
<div class="container-fluid pt-4">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4 p-4 shadow-sm rounded-lg" 
         style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white;">
        <div>
            <h1 class="h3 mb-1 font-weight-bold text-white">📰 Manajemen Berita</h1>
            <p class="mb-0 text-white-50 small">Kelola konten dan pop-up secara real-time.</p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-light btn-sm shadow-sm px-3 py-2 font-weight-bold text-primary">
            <i class="fas fa-plus-circle fa-sm mr-1"></i> Tambah Berita
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="dataTable" width="100%">
                    <thead class="bg-light text-uppercase small font-weight-bold">
                        <tr>
                            <th>#</th>
                            <th>Judul Berita</th>
                            <th class="text-center">Status Pop-up</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semua_berita as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $item->judul }}</strong>
                                    <div class="small text-muted">{{ Str::limit($item->ringkasan, 50) }}</div>
                                </td>
                                <td class="text-center">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" 
                                               class="custom-control-input btn-toggle-popup" 
                                               id="sw{{ $item->id }}" 
                                               data-id="{{ $item->id }}"
                                               {{ $item->is_popup ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="sw{{ $item->id }}"></label>
                                    </div>
                                </td>
                                <td class="small">{{ $item->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.berita.edit', $item->id) }}" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus berita ini?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('.btn-toggle-popup').on('change', function() {
        const id = $(this).data('id');
        const is_checked = $(this).is(':checked') ? 1 : 0;
        const _this = $(this);

        $.ajax({
            url: "{{ url('admin/berita') }}/" + id + "/toggle-popup",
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
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    // Refresh halaman agar UI mensinkronkan switch berita lain yang otomatis mati
                    location.reload();
                });
            },
            error: function(xhr) {
                _this.prop('checked', !is_checked);
                let errorMsg = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal memperbarui database!';
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg
                });
            }
        });
    });
});
</script>

<style>
    .custom-switch .custom-control-label::before { height: 1.5rem; width: 2.75rem; border-radius: 1rem; }
    .custom-switch .custom-control-label::after { width: calc(1.5rem - 4px); height: calc(1.5rem - 4px); border-radius: 50%; }
    .custom-switch .custom-control-input:checked ~ .custom-control-label::after { transform: translateX(1.25rem); }
    .table td { vertical-align: middle; }
</style>
@endsection