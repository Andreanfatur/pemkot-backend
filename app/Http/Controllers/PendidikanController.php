<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LembagaPendidikan; // Import Model yang sudah dibuat

class PendidikanController extends Controller
{
    /**
     * Menampilkan daftar semua lembaga pendidikan.
     * Corresponds to pages.pendidikan.index
     */
    public function index()
    {
        // Ambil semua data lembaga pendidikan dari database
        // Anda bisa menambahkan paginasi (paginate) atau filter di sini
        $lembagaPendidikans = LembagaPendidikan::orderBy('nama')->get(); 

        // Tampilkan view 'pages.pendidikan.index' dan kirim data
        return view('pages.pendidikan.index', compact('lembagaPendidikans'));
    }
    /**
     * Menampilkan detail spesifik dari sebuah lembaga pendidikan.
     * Corresponds to pages.pendidikan.show
     * Menggunakan Route Model Binding untuk LembagaPendidikan
     */
    public function show(LembagaPendidikan $lembagaPendidikan)
    {
        // Data lembaga pendidikan sudah di-fetch secara otomatis berkat Route Model Binding
        // (Berdasarkan ID di URL)
        // Tampilkan view 'pages.pendidikan.show' dan kirim data
        return view('pages.pendidikan.show', compact('lembagaPendidikan'));
    }
}