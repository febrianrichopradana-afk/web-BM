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
        Schema::create('alat_berat', function (Blueprint $table) { // Nama tabel singular: alat_berat
            $table->id(); // Kolom ID auto-increment (primary key)
            $table->string('nama_alat'); // Nama atau jenis alat berat (misal: Excavator, Bulldozer)
            $table->integer('jumlah_unit')->default(0);
            $table->string('merk')->nullable(); // Merk alat berat (misal: Caterpillar, Komatsu)
            $table->string('model')->nullable(); // Model atau seri alat berat
            $table->string('tahun_produksi')->nullable(); // Tahun produksi
            $table->string('nomor_seri'); // Nomor seri, harus unik
            $table->enum('status', ['tersedia','TidakTersedia'])->default('tersedia'); // Status alat berat
            $table->text('deskripsi')->nullable(); // Deskripsi tambahan tentang alat
            $table->string('lokasi')->nullable(); // Lokasi saat ini (misal: Proyek A, Gudang Utama)
            $table->string('foto')->nullable(); // Nama file atau path gambar alat berat
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alat_berat'); // Nama tabel singular: alat_berat
    }
};