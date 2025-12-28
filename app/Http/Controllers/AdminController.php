<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\KetuaUmum; 
use App\Models\Anggota; 
use App\Models\Dokumen; 
use App\Models\Berita;
use App\Models\Program; 
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Ambil data statistik
        $totalBerita = class_exists(Berita::class) ? Berita::count() : 0;
        $totalProgram = class_exists(Program::class) ? Program::count() : 0;
        $totalLayanan = 0; 
        $totalAnggota = class_exists(Anggota::class) ? Anggota::count() : 0;
        $totalDokumen = class_exists(Dokumen::class) ? Dokumen::count() : 0;

        // Hitung persentase untuk Chart
        $totalSemua = $totalBerita + $totalProgram + $totalLayanan;
        if ($totalSemua > 0) {
            $persenBerita = round(($totalBerita / $totalSemua) * 100);
            $persenProgram = round(($totalProgram / $totalSemua) * 100);
            $persenLayanan = round(($totalLayanan / $totalSemua) * 100);
        } else {
            $persenBerita = $persenProgram = $persenLayanan = 0;
        }

        return view('admin.dashboard', compact(
            'totalBerita', 'totalProgram', 'totalLayanan',
            'totalAnggota', 'totalDokumen',
            'persenBerita', 'persenProgram', 'persenLayanan'
        )); 
    }

    // Bagian yang salah di file AdminController.php Anda:
    public function tentang_kadin()
    {
        // Ini penyebabnya! Anda menyuruh admin membuka view milik pengunjung (landing page)
        return view('admin.tentang_kami.tentang_kadin');
    }

    public function ketuaumum() 
    { 
        $dataKetuaUmum = KetuaUmum::first(); 
        return view('admin.tentang_kami.ketua_umum', compact('dataKetuaUmum')); 
    }

    public function edit_ketua_umum() 
    { 
        $dataKetuaUmum = KetuaUmum::firstOrNew([]); 
        return view('admin.tentang_kami.ketua_umum_edit', compact('dataKetuaUmum')); 
    }

    public function update_ketua_umum(Request $request) 
    { 
        // Tambahkan logika update Ketua Umum di sini
        return redirect()->route('admin.ketua-umum')->with('success', 'Data berhasil diperbarui');
    }
    
    public function struktur_organisasi()
    {
        $anggota = class_exists(Anggota::class) ? Anggota::orderBy('posisi', 'asc')->get() : collect();
        $dewanPenasihat = $anggota->where('posisi', 'Dewan Penasihat');
        return view('admin.tentang_kami.struktur_organisasi', compact('dewanPenasihat', 'anggota'));
    }

    public function peraturan_pedoman() 
    {
        $dokumen = class_exists(Dokumen::class) ? Dokumen::orderBy('created_at', 'desc')->get() : collect();
        return view('admin.tentang_kami.peraturan_pedoman', compact('dokumen'));
    }

    public function storeDokumen(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|in:Peraturan,Pedoman',
            'file_dokumen' => 'required|file|mimes:pdf,doc,docx|max:5120', 
        ]);
        
        if ($request->hasFile('file_dokumen')) {
            $file = $request->file('file_dokumen');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/dokumen', $fileName);
            
            Dokumen::create([
                'judul' => $request->judul,
                'jenis' => $request->jenis,
                'file_path' => str_replace('public/', 'storage/', $path), 
                'file_size' => $file->getSize(), 
            ]);
        }
        return redirect()->route('admin.peraturan-pedoman')->with('success', 'Dokumen berhasil diunggah!');
    }

    public function destroyDokumen(Dokumen $dokumen)
    {
        if ($dokumen->file_path) {
            Storage::delete(str_replace('storage/', 'public/', $dokumen->file_path));
        }
        $dokumen->delete();
        return redirect()->back()->with('success', 'Dokumen berhasil dihapus!');
    }
}