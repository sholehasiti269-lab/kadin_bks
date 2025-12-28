<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GaleriVideoController extends Controller
{
    public function index()
    {
        return view('admin.media.video.index');
    }

    public function create()
    {
        return view('admin.media.video.create');
    }

    public function store(Request $request)
    {
        // Logika Penyimpanan Video/Link
        return redirect()->route('admin.galeri.video.index')->with('success', 'Video Galeri berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('admin.media.video.edit', compact('id'));
    }

    public function update(Request $request, string $id)
    {
        // Logika Update Video/Link
        return redirect()->route('admin.galeri.video.index')->with('success', 'Video ID ' . $id . ' berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        // Logika Hapus Video/Link
        return redirect()->route('admin.galeri.video.index')->with('success', 'Video ID ' . $id . ' berhasil dihapus.');
    }
}