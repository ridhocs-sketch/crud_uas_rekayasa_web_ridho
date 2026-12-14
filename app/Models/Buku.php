<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'id_buku',
        'gambar',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
    ];
}