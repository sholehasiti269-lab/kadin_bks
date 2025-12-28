<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// 1. Memastikan model terpanggil dengan benar
use App\Models\Program;
use App\Models\Berita;

class LandingController extends Controller
{
    public function index()
    {
        // 2. Ambil semua berita untuk list di landing page
        $semua_berita = Berita::latest()->get();

        // 3. Perbaikan Logika Pop-up: 
        // Menggunakan latest() agar yang muncul adalah data terbaru yang di-set popup.
        // Prioritas tetap: Cek Program dulu, jika tidak ada baru cek Berita.
        $popup = Program::where('is_popup', 1)->latest()->first() 
                 ?? Berita::where('is_popup', 1)->latest()->first();

        return view('landing', compact('semua_berita', 'popup'));
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita_detail', compact('berita'));
    }

    public function ketuaumum() 
    {
        // Gunakan angka 1 agar konsisten dengan database tinyint
        $ketua_umum = Berita::where('is_popup', 1)->latest()->first(); 
        return view('pages.ketua_umum', compact('ketua_umum'));
    }
}