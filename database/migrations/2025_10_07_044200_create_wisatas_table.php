<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wisatas', function (Blueprint $table) {
           $table->id();
            $table->string('nama');           // Field: Nama Wisata
            $table->string('lokasi');         // Field: Lokasi
            $table->string('google_maps_link')->nullable(); // Field: Link Google Maps
            $table->boolean('prioritas_landing_page')->default(false)->after('lokasi');
            $table->text('deskripsi');        // Field: Deskripsi
            $table->string('gambar')->nullable(); // Field: Gambar (menyimpan nama file)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wisatas');
    }
};
