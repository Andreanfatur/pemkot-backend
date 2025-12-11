<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'gambar_utama',
        'konten',
        'prioritas_landing_page',
    ];
}
