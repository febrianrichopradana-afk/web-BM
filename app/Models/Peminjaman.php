<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman'; // Pastikan ini cocok dengan nama tabel di migration

    protected $fillable = [
        'nama',
        'NoHp',
        'alamat',
        'tujuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'alat_berat',
        'alamat_pekerjaan',
        'foto_ktp', // Ini adalah field JSON gabungan
    ];

    protected $guarded = [];

    protected $casts = [
        'alat_berat' => 'array',
    ];
}
