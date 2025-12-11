<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder; // Import ini

class Kuliner extends Model
{
    use HasFactory;

     protected $fillable = [
        'nama_restoran',
        'alamat',
        'deskripsi',
        'google_maps_link',
        'gambar',
        'menu', // <-- TAMBAH FIELD MENU
        'prioritas_landing_page', // <-- Tambahkan ini
        'jam_buka',
        'jam_tutup',
    ];
    protected $casts = [
        'menu' => 'array',
    ];
    // Casting kolom 'restaurants' agar diubah menjadi array saat diakses
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }
}
