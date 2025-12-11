<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    //
     protected $fillable = [
        'nama',
        'lokasi',
        'deskripsi',
        'gambar', // Jangan lupa sertakan field gambar
        'prioritas_landing_page', // <-- Tambahkan ini
    ];
}
