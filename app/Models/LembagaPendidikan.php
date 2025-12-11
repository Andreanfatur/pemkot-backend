<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\JenisLembaga;
use App\Enums\AkreditasiLembaga;

class LembagaPendidikan extends Model
{
    use HasFactory;
    
    // Sesuaikan nama tabel jika berbeda
    protected $table = 'lembaga_pendidikans';

    protected $fillable = [
        'nama',
        'jenis_lembaga',
        'deskripsi',
        'gambar',
        'akreditasi',
        'prioritas_universitas',
        'prioritas_sekolah',
        'prioritas_pondok',
    ];

    // Casting kolom ke tipe Enum
    protected $casts = [
        'jenis_lembaga' => JenisLembaga::class,
        'akreditasi' => AkreditasiLembaga::class,
    ];
}