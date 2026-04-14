<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model // Nama kelas model adalah singular: Document
{
    use HasFactory;

    // Secara default, Laravel akan mengasumsikan nama tabel adalah 'documents' (jamak dari 'Document').
    // Jadi, Anda tidak perlu secara eksplisit menulis:
    // protected $table = 'documents';
    // Namun, jika Anda ingin lebih eksplisit atau jika nama tabel Anda benar-benar berbeda,
    // Anda bisa menambahkannya. Dalam kasus ini, kita biarkan Laravel menginfersikannya.

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kode',
        'nama',
        'isi',
        'kategori',
        'tanggal',
        'file_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal' => 'date', // Mengubah kolom 'tanggal' menjadi objek Carbon secara otomatis
    ];

    // Jika Anda memiliki relasi dengan model lain, Anda bisa mendefinisikannya di sini.
    // Contoh:
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }
}