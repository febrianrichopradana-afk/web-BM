<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarModel extends Model
{
    // Nama tabel jika tidak pakai konvensi jamak (komentars)
    protected $table = 'komentar';

    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'name',
        'email',
        'subjek',
        'pesan',
    ];
}
