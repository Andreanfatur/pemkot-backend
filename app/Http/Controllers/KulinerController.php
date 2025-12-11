<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use Illuminate\Http\Request;

class KulinerController extends Controller
{
    /**
     * Menampilkan daftar semua Kuliner dengan paginasi.
     * View: resources/views/pages/kuliner/index.blade.php
     */
    public function index()
    {
        $kuliners = Kuliner::latest()->paginate(9);
        // Memanggil view di pages.kuliner.index
        return view('pages.kuliner.index', compact('kuliners'));
    }
    /**
     * Menampilkan detail satu Kuliner berdasarkan ID.
     * View: resources/views/pages/kuliner/show.blade.php
     */
    public function show($id) // <-- Menerima $id
    {
        // Cari kuliner berdasarkan ID, atau tampilkan 404 jika tidak ditemukan
        $kuliner = Kuliner::findOrFail($id); // <-- Menggunakan findOrFail   
        // Memanggil view di pages.kuliner.show
        return view('pages.kuliner.show', compact('kuliner'));
    }
}