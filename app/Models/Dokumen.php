<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;
    
    // NAMA TABEL HARUS SINKRON DENGAN MIGRATION
    protected $table = 'dokumen'; 

    protected $fillable = [
        'judul',
        'jenis',
        'file_path',
        'file_size',
    ];
}