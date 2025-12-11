<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\PendidikanController;
use App\Http\Controllers\SejarahController;


// Route utama (landing page)



Route::get('/', [HomeController::class, 'landing'])->name('homepage');



/* --- Route untuk Halaman Statis --- */

// Route Sejarah
Route::get('/sejarah', function () {
    return view('pages.sejarah');
})->name('sejarah');

// Route untuk Berita
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

// Route untuk Kuliner
Route::get('/kuliner', [KulinerController::class, 'index'])->name('kuliner.index');

Route::get('/kuliner/{id}', [KulinerController::class, 'show'])->name('kuliner.show');

Route::get('/event', [EventController::class, 'index'])->name('event.index');

Route::get('/event/{id}', [EventController::class, 'show'])->name('event.show');

Route::get('/wisata', [WisataController::class, 'index'])->name('wisata.index');

Route::get('/wisata/{id}', [WisataController::class, 'show'])->name('wisata.show');


// 1. Route untuk Live Search (Dipanggil oleh AJAX, mengembalikan JSON)
Route::get('/api/search', [SearchController::class, 'searchApi'])->name('api.search');

// 2. Route untuk Pencarian Penuh (Dipanggil oleh form submit, mengembalikan View)
Route::get('/search', [SearchController::class, 'search'])->name('search');

// Route untuk menampilkan daftar lembaga pendidikan (pages.pendidikan.index)
Route::get('/pendidikan', [PendidikanController::class, 'index'])->name('pages.pendidikan.index');

// Route untuk menampilkan detail lembaga pendidikan (pages.pendidikan.show)
// Asumsi menggunakan primary key (id) untuk Route Model Binding
Route::get('/pendidikan/{lembagaPendidikan}', [PendidikanController::class, 'show'])->name('pages.pendidikan.show');

Route::get('/sejarah', [SejarahController::class, 'index'])->name('sejarah.index');
// Route untuk detail sejarah
Route::get('/sejarah/{id}', [SejarahController::class, 'show'])->name('sejarah.show');

// Contoh di routes/web.php
Route::get('/api/search', [App\Http\Controllers\SearchController::class, 'searchApi'])->name('api.search');