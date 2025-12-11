<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lembaga_pendidikans', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            // Kolom ENUM untuk Jenis Lembaga
            $table->boolean('prioritas_universitas')->nullable();
            $table->boolean('prioritas_sekolah')->nullable();
            $table->boolean('prioritas_pondok')->nullable();
            $table->enum('jenis_lembaga', ['perguruan_tinggi', 'sekolah', 'pesantren']); 
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            // Kolom ENUM untuk Akreditasi
            $table->enum('akreditasi', ['A', 'B', 'C', 'belum_terakreditasi']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lembaga_pendidikans');
    }
};