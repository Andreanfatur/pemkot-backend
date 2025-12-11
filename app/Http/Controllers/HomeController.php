<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kuliner;
use App\Models\Event;
use App\Models\Wisata; 
use App\Models\LembagaPendidikan;
use App\Models\Sejarah; // Import Model Sejarah

class HomeController extends Controller
{
    public function landing()
    {
        // --- Konten Umum Prioritas (Maks 10 Item) ---        
        $beritasPrioritas = Berita::where('prioritas_landing_page', true)
                                     ->orderBy('updated_at', 'desc') // Urutkan berdasarkan yang terbaru diprioritaskan
                                     ->get();

        $kulinersPrioritas = Kuliner::where('prioritas_landing_page', true)
                                        ->orderBy('updated_at', 'desc')
                                        ->get();

        $eventsPrioritas = Event::where('prioritas_landing_page', true)
                                 ->orderBy('updated_at', 'desc')

                                 ->get();
                                 
        $wisatasPrioritas = Wisata::where('prioritas_landing_page', true)
                                     ->orderBy('updated_at', 'desc')
                                     ->get();
        $sejarahPrioritas =Sejarah::where('prioritas_landing_page', true)
                                     ->orderBy('updated_at', 'desc')
                                     ->get();

        // --- Konten Sejarah Prioritas (Maks 3 Item) ---
        // Sejarah hanya memiliki satu kategori prioritas dengan batas 3 item
        $sejarahsPrioritas = Sejarah::where('prioritas_landing_page', true)
                                     ->orderBy('updated_at', 'desc')
                                     ->get();

        // --- Lembaga Pendidikan Prioritas (Dipisah Berdasarkan Jenis, Maks 6 Item per jenis) ---
        // 1. Sekolah (SD, SMP, SMA, dll.)
        $sekolahPrioritas = LembagaPendidikan::where('prioritas_sekolah', true)
                                             ->where('jenis_lembaga', 'sekolah')
                                             ->orderBy('updated_at', 'desc')
                                             ->take(4) 
                                             ->get();

        // 2. Pesantren
        $pesantrenPrioritas = LembagaPendidikan::where('prioritas_pondok', true)
                                               ->where('jenis_lembaga', 'pesantren')
                                               ->orderBy('updated_at', 'desc')
                                               ->take(4) 
                                               ->get();

        // 3. Perguruan Tinggi (Universitas, Politeknik, dll.)
        $perguruanTinggiPrioritas = LembagaPendidikan::where('prioritas_universitas', true)
                                                    ->where('jenis_lembaga', 'perguruan_tinggi')
                                                    ->orderBy('updated_at', 'desc')
                                                    ->take(4) 
                                                    ->get();

        // Kirim semua data prioritas ke view
        return view('home', [
            'beritas' => $beritasPrioritas,
            'kuliners' => $kulinersPrioritas,
            'events' => $eventsPrioritas,
            'wisatas' => $wisatasPrioritas,
            // Variabel Sejarah yang baru
            'sejarahs' => $sejarahsPrioritas,
            // Variabel Lembaga Pendidikan
            'sekolahs' => $sekolahPrioritas,
            'pesantrens' => $pesantrenPrioritas,
            'perguruan_tinggis' => $perguruanTinggiPrioritas,
        ]);
    }
}