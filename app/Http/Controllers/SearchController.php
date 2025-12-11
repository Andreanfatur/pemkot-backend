<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Kuliner;
use App\Models\Event;
use App\Models\Wisata; 
use App\Models\Sejarah; // DITAMBAHKAN
use App\Models\LembagaPendidikan; // DITAMBAHKAN

class SearchController extends Controller
{
    /**
     * Melakukan pencarian di berbagai model dan mengembalikan hasil dalam format JSON.
     * Dipanggil oleh permintaan AJAX Live Search (route: api.search).
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchApi(Request $request)
    {
        $query = $request->input('query');
        $results = collect();

        // Batasan untuk Live Search: minimal 3 karakter
        if (empty($query) || strlen($query) < 3) {
            return response()->json([]);
        }
        // 1. Pencarian di Model Berita
        $beritaResults = Berita::where('judul', 'like', "%{$query}%")
                               ->orWhere('konten', 'like', "%{$query}%")
                               ->limit(5)
                               ->get()
                               ->map(function ($item) {
                                   return [
                                       'title' => $item->judul,
                                       // Mengambil 100 karakter pertama dari konten
                                       'excerpt' => strip_tags(substr($item->konten, 0, 100)) . '...',
                                       // Route menggunakan slug
                                       'url' => route('berita.show', $item->slug), 
                                       'type' => 'Berita',
                                   ];
                               });
        
        $results = $results->concat($beritaResults);
        // 2. Pencarian di Model Kuliner
        $kulinerResults = Kuliner::where('nama_restoran', 'like', "%{$query}%")
                                 ->orWhere('deskripsi', 'like', "%{$query}%")
                                 ->limit(5)
                                 ->get()
                                 ->map(function ($item) {
                                     return [
                                         'title' => $item->nama_restoran,
                                         'excerpt' => strip_tags(substr($item->deskripsi, 0, 100)) . '...',
                                         // Route menggunakan ID (sesuai diskusi sebelumnya)
                                         'url' => route('kuliner.show', ['id' => $item->id]), 
                                         'type' => 'Kuliner',
                                     ];
                                 });

        $results = $results->concat($kulinerResults);
        // 3. Pencarian di Model Event
        $eventResults = Event::where('judul', 'like', "%{$query}%")
                                 ->orWhere('kegiatan', 'like', "%{$query}%")
                                 // Hapus pencarian berdasarkan 'tanggal' jika tipe datanya bukan string yang mudah dicari
                                 ->limit(5)
                                 ->get()
                                 ->map(function ($item) {
                                     return [
                                         'title' => $item->judul,
                                         'excerpt' => strip_tags(substr($item->kegiatan, 0, 100)) . '...',
                                         'url' => route('event.show', ['id' => $item->id]), 
                                         'type' => 'Event',
                                     ];
                                 });

        $results = $results->concat($eventResults);
        // 4. Pencarian di Model Wisata
        $wisataResults = Wisata::where('nama', 'like', "%{$query}%")
                                 ->orWhere('lokasi', 'like', "%{$query}%")
                                 ->orWhere('deskripsi', 'like', "%{$query}%")
                                 ->limit(5)
                                 ->get()
                                 ->map(function ($item) {
                                     return [
                                         'title' => $item->nama,
                                         'excerpt' => strip_tags(substr($item->deskripsi, 0, 100)) . '...',
                                         'url' => route('wisata.show', ['id' => $item->id]), 
                                         'type' => 'Wisata',
                                     ];
                                 });

        $results = $results->concat($wisataResults);
        // 5. Pencarian di Model SEJARAH (BARU DITAMBAHKAN)
        $sejarahResults = Sejarah::where('judul', 'like', "%{$query}%")
                                 ->orWhere('cerita', 'like', "%{$query}%")
                                 ->limit(5)
                                 ->get()
                                 ->map(function ($item) {
                                     return [
                                         'title' => $item->judul,
                                         'excerpt' => strip_tags(substr($item->cerita, 0, 100)) . '...',
                                         'url' => route('sejarah.show', ['id' => $item->id]), 
                                         'type' => 'Sejarah',
                                     ];
                                 });

        $results = $results->concat($sejarahResults);
        
        // 6. Pencarian di Model LEMBAGA PENDIDIKAN (BARU DITAMBAHKAN)
        // Asumsi kolom yang dicari adalah 'nama', 'jenis', dan 'alamat'
        $pendidikanResults = LembagaPendidikan::where('nama', 'like', "%{$query}%")
                                              ->orWhere('jenis_lembaga', 'like', "%{$query}%")
                                              ->limit(5)
                                              ->get()
                                              ->map(function ($item) {
                                                  // 'excerpt' menampilkan jenis dan alamat
                                                  $excerpt = $item->jenis . ' - ' . Str::limit($item->alamat, 80); 
                                                  return [
                                                      'title' => $item->nama,
                                                      'excerpt' => $excerpt, 
                                                      // Asumsi route pendidikan menggunakan ID
                                                      'url' => route('pendidikan.show', ['id' => $item->id]), 
                                                      'type' => 'Pendidikan',
                                                  ];
                                              });

        $results = $results->concat($pendidikanResults);

        // Gabungkan semua hasil, acak, dan batasi hingga 10 hasil untuk Live Search
        // Menggunakan shuffle agar hasil dari berbagai model muncul secara merata
        return response()->json($results->shuffle()->take(10)); 
    }

    /**
     * Menampilkan halaman landing dengan hasil pencarian penuh.
     * ... (Metode search lainnya di sini) ...
     */
    public function search(Request $request)
    {
        // ... (Logika search tetap sama, namun Anda harus memastikan 
        // variabel $sejarahPrioritas dan $sekolahPrioritas/dll. di bawah sudah 
        // menggunakan model LembagaPendidikan yang benar untuk kompatibilitas home.blade.php) ...

        $query = $request->input('query');
        
        // Cek jika query kosong, lemparkan ke halaman landing biasa
        if (empty($query)) {
            return redirect()->route('home'); // Ubah ke route halaman utama Anda yang benar
        }

        // ... (sisanya dari metode search) ...
        // ... Pastikan Anda juga menambahkan logika pencarian penuh untuk Sejarah dan LembagaPendidikan di metode search() ...
        
        // Contoh penambahan di metode search() untuk pencarian penuh
        // $sejarahResults = Sejarah::where('judul', 'like', "%{$query}%")
        //                          ->orWhere('cerita', 'like', "%{$query}%")
        //                          ->paginate($perPage, ['*'], 'sejarah_page');
        //
        // $pendidikanResults = LembagaPendidikan::where('nama', 'like', "%{$query}%")
        //                                      ->orWhere('jenis', 'like', "%{$query}%")
        //                                      ->orWhere('alamat', 'like', "%{$query}%")
        //                                      ->paginate($perPage, ['*'], 'pendidikan_page');
        // ...
        
        // return view('home', [ ... ]);
    }
}