<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        // Nama tabel 'documents' (jamak) sesuai konvensi Laravel
        Schema::create('documents', function (Blueprint $table) {
            $table->id(); // Kolom ID auto-increment (primary key)
            $table->string('kode')->unique(); // Kode dokumen, harus unik
            $table->string('nama'); // Nama dokumen
            $table->text('isi'); // Isi atau deskripsi dokumen
            $table->string('kategori'); // Kategori dokumen
            $table->date('tanggal'); // Tanggal dokumen
            $table->string('file_path'); // Path atau lokasi file yang diunggah
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents'); // Hapus tabel jika migrasi di-rollback
    }
};