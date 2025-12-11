<?php

namespace App\Http\Controllers;

use App\Models\Sejarah; // Pastikan Anda membuat Model Sejarah
use Illuminate\Http\Request;

class SejarahController extends Controller
{
    /**
     * Menampilkan daftar semua cerita sejarah.
     * Mengambil data dan melakukan pagination.
     */
    public function index()
    {
        // Ambil semua data sejarah, urutkan dari yang terbaru (atau sesuai kebutuhan), dan lakukan pagination.
        $sejarahs = Sejarah::orderBy('created_at', 'desc')->paginate(10); 
        // Mengirim data ke view index
        return view('pages.sejarah.index', compact('sejarahs'));
    }
    /**
     * Menampilkan detail spesifik dari satu cerita sejarah berdasarkan ID.
     * Menggunakan kolom 'judul' dan 'cerita' dari migration.
     * * @param int $id ID dari Cerita Sejarah
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Cari cerita sejarah berdasarkan ID atau tampilkan error 404 jika tidak ditemukan
        $sejarah = Sejarah::findOrFail($id); 
        // Mengirim data ke view show
        return view('pages.sejarah.show', compact('sejarah'));
    }
}