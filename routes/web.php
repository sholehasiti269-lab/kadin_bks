<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProgramController;

/*
|--------------------------------------------------------------------------
| 1. ROUTE PUBLIK (Tampilan Pengunjung)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::controller(LandingController::class)->group(function () {
    Route::get('/tentang-kadin', function () { return view('pages.tentang_kadin'); })->name('tentang_kadin');
    Route::get('/ketua-umum', 'ketuaumum')->name('ketua_umum');
    Route::get('/struktur-organisasi', function () { return view('pages.struktur_organisasi'); })->name('struktur_organisasi');
    Route::get('/peraturan-pedoman', function () { return view('pages.peraturan_pedoman'); })->name('peraturan_pedoman');
    Route::get('/hymne', function () { return view('pages.hymne'); })->name('hymne');
});

Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/wikiexport', function () { return view('pages.layanan.wikiexport'); })->name('wikiexport');
    Route::get('/apec', function () { return view('pages.layanan.apec'); })->name('apec');
    Route::get('/coo', function () { return view('pages.layanan.coo'); })->name('coo');
    Route::get('/mediasi', function () { return view('pages.layanan.mediasi'); })->name('mediasi');
    Route::get('/skkp', function () { return view('pages.layanan.skkp'); })->name('skkp');
    Route::get('/pajak', function () { return view('pages.layanan.pajak'); })->name('pajak');
    Route::get('/forum', function () { return view('pages.layanan.forum'); })->name('forum');
});

Route::get('/berita-list', function () { return view('pages.berita'); })->name('berita');
Route::get('/berita-baca/{id}', [LandingController::class, 'show'])->name('berita_detail');
Route::get('/galeri-kegiatan', function () { return view('pages.Galeri'); })->name('Galeri');
Route::get('/keanggotaan', function () { return view('pages.keanggotaan'); })->name('keanggotaan');
Route::get('/program-kadin', function () { return view('pages.program'); })->name('program');
Route::get('/kontak-kami', function () { return view('pages.kontak'); })->name('kontak');


Route::get('/program/{id}', [App\Http\Controllers\ProgramController::class, 'show'])->name('program.show');
Route::get('/berita/{id}', [App\Http\Controllers\BeritaController::class, 'show'])->name('berita.show');/*

|--------------------------------------------------------------------------
| 2. AUTENTIKASI
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| 3. ROUTE ADMIN (Proteksi Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // --- MANAJEMEN BERITA ---
    // Toggle Popup diletakkan DI ATAS resource agar tidak dianggap sebagai ID
    Route::post('/berita/{id}/toggle-popup', [BeritaController::class, 'togglePopup'])->name('berita.toggle-popup');
    Route::resource('berita', BeritaController::class);

    // --- MANAJEMEN PROGRAM ---
    // Perbaikan Root: Jangan tulis '/admin' lagi karena sudah ada di prefix group
    Route::post('/program/{id}/toggle-popup', [ProgramController::class, 'togglePopup'])->name('program.toggle-popup');
    Route::resource('program', ProgramController::class);

    // Galeri
    Route::get('/galeri-gambar', [BeritaController::class, 'galeri'])->name('galeri-gambar.index');
    Route::get('/galeri-video', [BeritaController::class, 'video'])->name('galeri-video.index');

    // Konten Statis & Dokumen
    Route::controller(AdminController::class)->group(function () {
        Route::get('/kelola-ketua', 'ketuaumum')->name('ketua-umum'); 
        Route::get('/kelola-ketua/edit', 'edit_ketua_umum')->name('ketua-umum.edit'); 
        Route::put('/kelola-ketua/update', 'update_ketua_umum')->name('ketua-umum.update'); 
        Route::get('/kelola-struktur', 'struktur_organisasi')->name('struktur-organisasi');
        Route::get('/kelola-peraturan', 'peraturan_pedoman')->name('peraturan-pedoman');
        Route::post('/dokumen/store', 'storeDokumen')->name('dokumen.store');
        Route::delete('/dokumen/{dokumen}', 'destroyDokumen')->name('dokumen.destroy');
    });

    Route::get('/layanan', function() { return view('admin.layanan.index'); })->name('layanan.index');
});