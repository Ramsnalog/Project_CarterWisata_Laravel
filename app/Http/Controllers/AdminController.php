<?php

namespace App\Http\Controllers;

use App\Models\PaketWisata;
use App\Models\DaftarMobil;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // READ: Menampilkan semua paket di tabel admin
    public function index() {
        $semua_paket = PaketWisata::with('mobil')->get();
        return view('admin.kelolapaket', compact('semua_paket'));
    }

    // CREATE: Menampilkan form tambah
    public function create() {
        $mobil = DaftarMobil::all();
        return view('admin.buatpaket', compact('mobil'));
    }

    // STORE: Menyimpan data paket baru
    public function store(Request $request) {
        $request->validate([
            'nama_paket' => 'required',
            'car_id'     => 'required',
            'destinasi'  => 'required',
            'harga'      => 'required|numeric',
            'foto_url'   => 'nullable|url',
        ]);

        PaketWisata::create($request->all());
        return redirect()->route('admin.index')->with('success', 'Paket berhasil ditambahkan!');
    }

    // EDIT: Menampilkan form edit dengan data lama
    public function edit($id) {
        $paket = PaketWisata::findOrFail($id);
        $mobil = DaftarMobil::all();
        return view('admin.editpaket', compact('paket', 'mobil'));
    }

    // UPDATE: Memperbarui data di database
    public function update(Request $request, $id) {
        $request->validate([
            'nama_paket' => 'required',
            'car_id'     => 'required',
            'destinasi'  => 'required',
            'harga'      => 'required|numeric',
        ]);

        $paket = PaketWisata::findOrFail($id);
        $paket->update($request->all());
        return redirect()->route('admin.index')->with('success', 'Paket berhasil diperbarui!');
    }

    // DELETE: Menghapus paket
    public function destroy($id) {
        $paket = PaketWisata::findOrFail($id);
        $paket->delete();
        return redirect()->route('admin.index')->with('success', 'Paket berhasil dihapus!');
    }
}