{{--
    KOMPONEN ACTION BUTTONS UNTUK TABEL
    Perlu dipastikan Anda memiliki route yang sesuai:
    - Edit: route('admin.dokumen.edit', $id)
    - Delete: route('admin.dokumen.destroy', $id)
--}}

<a href="#" class="btn btn-sm btn-info text-white mr-1" title="Lihat Dokumen">
    <i class="fas fa-eye"></i>
</a>
<button class="btn btn-sm btn-kadin-edit mx-1" title="Edit Dokumen" 
        data-toggle="modal" data-target="#modalEditDokumen">
    <i class="fas fa-edit"></i>
</button>
<form action="#" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-kadin-red mx-1" title="Hapus Dokumen" onclick="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?')">
        <i class="fas fa-trash-alt"></i>
    </button>
</form>