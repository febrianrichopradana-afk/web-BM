<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatBerat extends Model // Nama kelas model: AlatBerat
{
    use HasFactory;

    // Karena Anda menggunakan nama tabel 'alat_berat' (singular) yang tidak mengikuti konvensi plural Laravel,
    // Anda harus secara eksplisit mendeklarasikan nama tabelnya.
    protected $table = 'alat_berat';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_alat',
        'jumlah_unit',
        'merk',
        'model',
        'tahun_produksi',
        'nomor_seri',
        'status',
        'deskripsi',
        'lokasi',
        'foto',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_produksi' => 'date', // Mengubah kolom 'tanggal_produksi' menjadi objek Carbon (jika ada)
                                     // Tapi di migrasi Anda 'tahun_produksi' adalah string, jadi mungkin tidak perlu.
                                     // Jika 'tahun_produksi' tetap string, baris ini bisa dihapus.
    ];

    // Jika Anda punya relasi dengan model lain, Anda bisa mendefinisikannya di sini.
    // Contoh:
    /*
    public function proyek()
    {
        return $this->belongsTo(Proyek::class, 'id_proyek'); // Misal ada kolom 'id_proyek'
    }
    */
}