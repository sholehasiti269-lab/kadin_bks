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
        // Gunakan nama 'dokumen' (tunggal) agar lebih mudah dikelola, 
        // kemudian kita set $table = 'dokumen' di Model.
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id();
            
            // Kolom-kolom untuk Dokumen (Perbaikan)
            $table->string('judul', 255);
            $table->enum('jenis', ['Peraturan', 'Pedoman']); // Hanya bisa 'Peraturan' atau 'Pedoman'
            $table->string('file_path', 500); // Path lengkap ke file (PDF/DOCX)
            $table->bigInteger('file_size'); // Ukuran file dalam bytes
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};