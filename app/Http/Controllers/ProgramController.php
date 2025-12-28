<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Berita;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
    use Image; // Import facade Intervention Image di bagian atas

class ProgramController extends Controller
{
    public function index()
    {
        // Mengambil data dengan variabel yang sesuai untuk View @foreach($semua_program as $item)
        $semua_program = Program::all(); 
        return view('admin.program.index', compact('semua_program'));
    }
    
    public function show($id)
    {
        // Mengambil data program berdasarkan ID
        $data = \App\Models\Program::findOrFail($id);
        
        return view('admin.berita.show', compact('data'));
    }

    public function create()
    {
        return view('admin.program.create'); 
    }


    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg',
        ]);

        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $path = public_path('images/program/' . $nama_file);

            // --- DISINI KODE TERSEBUT DILETAKKAN ---
            // Membaca gambar, memotong otomatis ke 800x1000, lalu simpan
            Image::make($file)->fit(800, 1000)->save($path);
            
            // Simpan data ke database
            $program = new Program;
            $program->judul = $request->judul;
            $program->gambar = $nama_file;
            $program->save();
        }

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }

public function togglePopup(Request $request, $id)
{
    try {
        $program = \App\Models\Program::findOrFail($id);
        
        // Update nilai is_popup (0 atau 1)
        $program->is_popup = $request->is_popup;
        $program->save();

        return response()->json([
            'success' => true,
            'message' => 'Status Pop-up berhasil diperbarui di database!'
        ]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

}