<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KetuaUmum extends Model
{
    use HasFactory;

    // Nama table di database
    protected $table = 'ketua_umums'; 

    /**
     * The attributes that are mass assignable.
     * Kolom-kolom ini yang akan diizinkan diisi dari form.
     */
    protected $fillable = [
        'nama_lengkap',
        'periode_jabatan',
        'tempat_tanggal_lahir',
        'pendidikan_terakhir',
        'deskripsi_visi_misi',
        'foto_path',
    ];
}