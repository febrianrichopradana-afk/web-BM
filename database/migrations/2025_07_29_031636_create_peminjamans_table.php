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
        // Buat tabel peminjaman
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable();
            $table->string('NoHp')->nullable();
            $table->string('foto_ktp')->nullable();
            $table->text('alamat')->nullable();
            $table->text('alamat_pekerjaan')->nullable();
            $table->string('tujuan')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->json('alat_berat')->nullable(); // Data alat dalam format JSON
            $table->timestamps();
        });

        // Tambahkan kolom status ke tabel alat_berat jika belum ada
        if (!Schema::hasColumn('alat_berat', 'status')) {
            Schema::table('alat_berat', function (Blueprint $table) {
                $table->string('status')->default('tersedia')->after('deskripsi');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');

        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn('foto_ktp');
        });

        // Rollback kolom status dari tabel alat_berat
        Schema::table('alat_berat', function (Blueprint $table) {
            if (Schema::hasColumn('alat_berat', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
