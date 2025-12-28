{{-- MODAL TAMBAH DOKUMEN --}}
<div class="modal fade" id="modalTambahDokumen" tabindex="-1" role="dialog" aria-labelledby="modalTambahDokumenLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header bg-kadin-blue text-white" style="border-radius: 10px 10px 0 0;">
                <h5 class="modal-title" id="modalTambahDokumenLabel"><i class="fas fa-file-upload mr-2"></i> Upload Dokumen Peraturan/Pedoman</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    
                    <div class="form-group">
                        <label for="judul">Judul Dokumen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control input-kadin-yellow" id="judul" name="judul" required>
                    </div>

                    <div class="form-group">
                        <label for="jenis">Jenis Dokumen <span class="text-danger">*</span></label>
                        <select class="form-control input-kadin-yellow" id="jenis" name="jenis" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Peraturan">Peraturan</option>
                            <option value="Pedoman">Pedoman</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="file_dokumen">Upload File (PDF/DOC/DOCX) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control-file" id="file_dokumen" name="file_dokumen" required>
                        <small class="form-text text-muted">Maksimal ukuran file 5 MB.</small>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-kadin-red" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark-kadin">Upload & Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- CATATAN: Untuk EDIT, Anda dapat menduplikasi modal ini dengan ID berbeda (#modalEditDokumen) 
    dan mengisinya dengan data lama menggunakan JavaScript/Ajax. --}}