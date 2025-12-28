<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GaleriGambarController extends Controller
{
    public function index()
    {
        return view('admin.media.gambar.index');
    }

    public function create()
    {
        return view('admin.media.gambar.create');
    }

    public function store(Request $request)
    {
        // Logika Penyimpanan Gambar
        return redirect()->route('admin.galeri.gambar.index')->with('success', 'Gambar Galeri berhasil diunggah.');
    }

    public function edit(string $id)
    {
        return view('admin.media.gambar.edit', compact('id'));
    }

    public function update(Request $request, string $id)
    {
        // Logika Update Gambar
        return redirect()->route('admin.galeri.gambar.index')->with('success', 'Gambar ID ' . $id . ' berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        // Logika Hapus Gambar
        return redirect()->route('admin.galeri.gambar.index')->with('success', 'Gambar ID ' . $id . ' berhasil dihapus.');
    }
}