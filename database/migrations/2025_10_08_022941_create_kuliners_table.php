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
        Schema::create('kuliners', function (Blueprint $table) {
            $table->id();
            $table->string('nama_restoran');      // Field: Nama Restoran
            $table->boolean('prioritas_landing_page')->default(false)->after('nama_restoran');
            $table->string('alamat');             // Field: Alamat
            $table->string('jam_buka')->nullable()->after('alamat');
            $table->string('jam_tutup')->nullable()->after('jam_buka');
            $table->text('deskripsi');            // Field: Deskripsi
            $table->string('google_maps_link')->nullable(); // Field: Link Google Maps
            $table->string('gambar')->nullable(); // Field: Gambar
            $table->json('menu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuliners');
    }
};
