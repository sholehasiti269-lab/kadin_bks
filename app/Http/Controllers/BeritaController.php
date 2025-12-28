<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Program; 
use Illuminate\Support\Facades\File; 

class BeritaController extends Controller 
{
    public function index() {
        // Gunakan nama variabel sesuai yang diminta file blade (semua_berita)
        $semua_berita = \App\Models\Berita::latest()->get();
        return view('admin.berita.index', compact('semua_berita'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    // --- FUNGSI BARU UNTUK MEMPERBAIKI ERROR 'Undefined Method' ---
    
    public function program()
    {
        return view('admin.program.index');
    }

    public function galeri()
    {
        // Mengarahkan ke resources/views/admin/galeri/gambar/index.blade.php
        return view('admin.galeri.gambar.index');
    }

    public function video()
    {
        // Mengarahkan ke resources/views/admin/galeri/video/index.blade.php
        return view('admin.galeri.video.index');
    }

    // --- AKHIR FUNGSI BARU ---

    public function store(Request $request)
    {
        $request->validate([
            'judul'             => 'required',
            'ringkasan'          => 'required',
            'konten'            => 'required',
            'gambar'            => 'required|image|mimes:jpeg,png,jpg|max:2048', 
            'gambar_lainnya.*'  => 'image|mimes:jpeg,png,jpg|max:2048', 
            'video'             => 'nullable|mimes:mp4,mov,ogg,qt|max:50000', 
        ]);

        $nama_utama = null;
        if ($request->hasFile('gambar')) { 
            $file = $request->file('gambar');
            $nama_utama = time() . '_utama.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/berita'), $nama_utama);
        }

        $daftar_lainnya = [];
        if ($request->hasFile('gambar_lainnya')) {
            foreach ($request->file('gambar_lainnya') as $file) {
                $nama_file = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/berita'), $nama_file);
                $daftar_lainnya[] = $nama_file;
            }
        }

        $nama_video = null;
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $nama_video = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('videos/berita'), $nama_video);
        }

        Berita::create([
            'judul'          => $request->judul,
            'ringkasan'      => $request->ringkasan,
            'konten'         => $request->konten,
            'gambar'         => $nama_utama,
            'gambar_lainnya' => json_encode($daftar_lainnya), 
            'video'          => $nama_video, 
            'is_popup'       => false,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diterbitkan!');
    }

    public function showBerita($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.show', compact('berita'));
    }

    // Di BeritaController.php
    public function show($id) {
        $data = Berita::findOrFail($id);
        return view('admin.berita.show', compact('data'));
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->gambar && File::exists(public_path('images/berita/' . $berita->gambar))) {
            File::delete(public_path('images/berita/' . $berita->gambar));
        }

        $lainnya = json_decode($berita->gambar_lainnya, true);
        if ($lainnya) {
            foreach ($lainnya as $g) {
                if (File::exists(public_path('images/berita/' . $g))) {
                    File::delete(public_path('images/berita/' . $g));
                }
            }
        }

        if ($berita->video && File::exists(public_path('videos/berita/' . $berita->video))) {
            File::delete(public_path('videos/berita/' . $berita->video));
        }

        $berita->delete();
        return redirect()->route('admin.berita.index')->with('success', 'Berita dan semua file media dihapus!');
    }

public function togglePopup(Request $request, $id, $type = 'berita')
{
    try {
        // Matikan semua popup lama (berita & program)
        Berita::query()->update(['is_popup' => 0]);
        Program::query()->update(['is_popup' => 0]);

        // Ambil data berdasarkan tipe (berita atau program)
        $model = ($type === 'program') ? Program::findOrFail($id) : Berita::findOrFail($id);
        
        $model->is_popup = $request->is_popup ? 1 : 0;
        $model->save();

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}
}