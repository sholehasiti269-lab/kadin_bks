<div class="modal fade" id="modalTambahAnggota" tabindex="-1" role="dialog" aria-labelledby="modalTambahAnggotaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header bg-kadin-blue text-white" style="border-radius: 10px 10px 0 0;">
                <h5 class="modal-title" id="modalTambahAnggotaLabel"><i class="fas fa-user-plus mr-2"></i> Tambah Anggota Organisasi</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" class="form-control input-kadin-yellow" id="nama_lengkap" name="nama_lengkap" required>
                    </div>

                    <div class="form-group">
                        <label for="jabatan">Jabatan</label>
                        <input type="text" class="form-control input-kadin-yellow" id="jabatan" name="jabatan" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="posisi">Bagian/Divisi</label>
                        <select class="form-control input-kadin-yellow" id="posisi" name="posisi" required>
                            <option value="Dewan Pertimbangan">Dewan Pertimbangan</option>
                            <option value="Badan Pengurus Harian">Badan Pengurus Harian</option>
                            <option value="Komite Tetap">Komite Tetap</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="foto">Foto Profil (Opsional)</label>
                        <input type="file" class="form-control-file" id="foto" name="foto">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-kadin-red" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark-kadin">Simpan Anggota</button>
                </div>
            </form>
        </div>
    </div>
</div>