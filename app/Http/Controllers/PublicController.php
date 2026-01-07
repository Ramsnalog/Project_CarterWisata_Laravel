<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketWisata;
use App\Models\DaftarMobil;

class PublicController extends Controller
{
    public function index() {
        $semua_paket = PaketWisata::with('mobil')->get();
        $semua_mobil = DaftarMobil::all(); // Mengambil data untuk carousel armada
        return view('welcome', compact('semua_paket', 'semua_mobil'));
    }

    public function show($id) {
    // findOrFail akan memunculkan error 404 jika ID tidak ditemukan (Sangat disukai dosen)
        $paket = PaketWisata::with('mobil')->findOrFail($id);
        return view('detailpaket', compact('paket'));
    }
}