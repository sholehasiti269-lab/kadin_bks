{{--
    KOMPONEN KARTU ANGGOTA
    Digunakan di Struktur Organisasi
    Props: $nama, $jabatan, $foto_url (opsional)
--}}
<div class="anggota-card">
    <div class="anggota-photo-circle">
        @if ($foto_url)
            <img src="{{ asset($foto_url) }}" alt="{{ $nama }}">
        @else
            {{-- Placeholder jika foto belum diunggah --}}
            <i class="fas fa-user-circle fa-4x text-secondary mt-1"></i>
        @endif
    </div>
    <p class="name mb-0">{{ $nama }}</p>
    <p class="jabatan">{{ $jabatan }}</p>
    
    {{-- Tombol Aksi (Edit dan Hapus) --}}
    <div class="mt-3">
        <button class="btn btn-sm btn-kadin-edit mx-1" title="Edit Anggota">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-sm btn-kadin-red mx-1" title="Hapus Anggota">
            <i class="fas fa-trash-alt"></i>
        </button>
    </div>
</div>