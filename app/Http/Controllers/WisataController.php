<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    /**
     * Menampilkan daftar semua tempat wisata dengan pagination.
     * Menggunakan folder 'pages/wisata/index' sesuai permintaan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua data wisata dan lakukan pagination
        $wisatas = Wisata::orderBy('nama', 'asc')->paginate(12);

        return view('pages.wisata.index', compact('wisatas'));
    }
    /**
     * Menampilkan detail spesifik dari satu tempat wisata berdasarkan ID.
     * Menggunakan folder 'pages/wisata/show' sesuai permintaan.
     *
     * @param int $id ID dari Tempat Wisata
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Cari tempat wisata berdasarkan ID atau tampilkan 404 jika tidak ditemukan
        $wisata = Wisata::findOrFail($id);
        return view('pages.wisata.show', compact('wisata'));
    }
}
