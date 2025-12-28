<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pastikan NAMA KELAS ini sama persis dengan nama file migration Anda
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ketua_umums', function (Blueprint $table) {
            $table->id();
            // --- KOLOM DATA YANG DIBUTUHKAN ---
            $table->string('nama_lengkap', 255);
            $table->string('periode_jabatan', 50)->nullable();
            $table->string('tempat_tanggal_lahir', 255)->nullable();
            $table->string('pendidikan_terakhir', 255)->nullable();
            $table->text('deskripsi_visi_misi')->nullable();
            $table->string('foto_path', 255)->nullable();
            // ----------------------------------
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ketua_umums');
    }
};