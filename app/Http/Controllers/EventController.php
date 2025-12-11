<?php

namespace App\Http\Controllers;

use App\Models\Event; // Pastikan Anda memiliki Model Event
use Illuminate\Http\Request;

class EventController extends Controller
{
    /*** Menampilkan daftar semua event.*/
    public function index()
    {
        // Ambil semua event, urutkan dari yang terbaru (tanggal) dan lakukan pagination
        $events = Event::orderBy('tanggal', 'desc')->paginate(10); 

        return view('pages.event.index', compact('events'));
    }
    /**     * Menampilkan detail event berdasarkan ID.     */
    public function show($id)
    {
        // Cari event berdasarkan ID atau tampilkan error 404 jika tidak ditemukan
        $event = Event::findOrFail($id); 
        return view('pages.event.show', compact('event'));
    }
}