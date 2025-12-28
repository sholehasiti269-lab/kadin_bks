<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $fillable = [
        'judul', 
        'ringkasan', 
        'konten', 
        'gambar', 
        'gambar_lainnya', 
        'video', 
        'is_popup'
    ];

    protected $casts = [
        'gambar_lainnya' => 'array', 
        'video' => 'array',
    ];

}