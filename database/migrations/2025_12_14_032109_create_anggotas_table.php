<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // CATATAN: Karena migration dibuat dengan nama 'anggotas',
        // saya akan menggunakan nama tabel 'anggota' di sini, dan
        // mengeset protected $table = 'anggota'; di Model Anggota.
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            
            // Kolom-kolom untuk Anggota Struktur Organisasi (PERBAIKAN)
            $table->string('nama_lengkap', 255);
            $table->string('jabatan', 255); // Contoh: Ketua Komite Tetap
            
            // Kolom ini yang menyebabkan Error 1054 sebelumnya
            $table->enum('posisi', [
                'Dewan Penasihat', 
                'Dewan Pertimbangan', 
                'Badan Pengurus Harian', 
                'Wakil Ketua Umum Koordinator', 
                'Komite Tetap'
            ]);
            
            $table->text('foto_path')->nullable(); // Path gambar profil anggota
            $table->integer('urutan')->default(0); // Untuk mengatur urutan tampilan
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota'); // Drop tabel 'anggota'
    }
};