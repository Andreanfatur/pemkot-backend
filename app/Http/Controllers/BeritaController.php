<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    // Method untuk menampilkan daftar semua berita
    public function index()
    {
        $beritas = Berita::latest()->paginate(9); 
        
        // Panggil view di resources/views/pages/berita/index.blade.php
        return view('pages.berita.index', compact('beritas')); 
    }

    // Method untuk menampilkan detail satu berita berdasarkan slug
    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        
        // Panggil view di resources/views/pages/berita/show.blade.php
        return view('pages.berita.show', compact('berita')); 
    }
}