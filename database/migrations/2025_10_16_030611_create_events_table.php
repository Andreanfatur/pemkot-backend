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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('judul');              // Field: Judul Event
            $table->boolean('prioritas_landing_page')->default(false)->after('judul');
            $table->date('tanggal');              // Field: Tanggal Event (Tipe Date)
            $table->text('kegiatan');             // Field: Deskripsi/Kegiatan
            $table->string('gambar')->nullable()->after('kegiatan');
            $table->timestamps();
            $table->text('deskripsi')->nullable()->after('kegiatan');
            $table->text('jadwal')->nullable()->after('tanggal_mulai');
            $table->text('detail_lokasi')->nullable()->after('link_google_maps');
        
        // Kolom Link URL
        $table->string('link_google_maps', 2048)->nullable()->after('detail_waktu');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
