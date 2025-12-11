<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'judul',
        'prioritas_landing_page',
        'tanggal',
        'tanggal_mulai',
        'tanggal_selesai',
        'detail_waktu',
        'kegiatan',
        'deskripsi',
        'jadwal',
        'detail_lokasi',
        'link_google_maps',
        'gambar',
    ];

    // Casting kolom tanggal agar otomatis menjadi Carbon instance
    protected $casts = [
        'tanggal' => 'date',
    ];
}
