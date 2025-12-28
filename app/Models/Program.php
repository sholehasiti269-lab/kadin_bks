<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika berbeda (Opsional jika nama tabel sudah 'programs')
    protected $table = 'programs';

    // Daftarkan kolom yang boleh diisi (Mass Assignable) sesuai gambar tabel Anda
    protected $fillable = [
        'judul',
        'kategori',
        'tanggal',
        'deskripsi',
        'gambar',
        'is_popup'
    ];
}