<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    use HasFactory;

    protected $table = 'komentar'; // nama tabel kamu di database

    protected $fillable = [
        'name',
        'email',
        'subjek',
        'pesan',
    ];
}
