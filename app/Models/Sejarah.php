<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sejarah extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'cerita',
        'prioritas_landing_page',
        'gambar', // <-- TAMBAHAN
    ];

    protected $casts = [
        'prioritas_landing_page' => 'boolean',
    ];
}