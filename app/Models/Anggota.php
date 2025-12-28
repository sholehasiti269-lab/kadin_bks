<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;
    
    // NAMA TABEL HARUS SINKRON DENGAN MIGRATION
    protected $table = 'anggota'; 

    protected $fillable = [
        'nama_lengkap',
        'jabatan',
        'posisi',
        'foto_path',
        'urutan',
    ];
}