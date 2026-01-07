<?php

namespace Database\Seeders;

use App\Models\DaftarMobil;
use App\Models\PaketWisata;
use Illuminate\Database\Seeder;

class WisataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Masukkan Data Mobil (Sesuai Pilihan Anda)
        $calya = DaftarMobil::create([
            'nama_mobil' => 'Calya',
            'kapasitas'  => '7 Orang'
        ]);

        $sigra = DaftarMobil::create([
            'nama_mobil' => 'Sigra',
            'kapasitas'  => '7 Orang'
        ]);

        $avanza = DaftarMobil::create([
            'nama_mobil' => 'Avanza',
            'kapasitas'  => '7 Orang'
        ]);

        $innova = DaftarMobil::create([
            'nama_mobil' => 'Innova Reborn',
            'kapasitas'  => '7 Orang'
        ]);

        $hiace = DaftarMobil::create([
            'nama_mobil' => 'Hiace Commuter',
            'kapasitas'  => '16 Orang'
        ]);

        // 2. Masukkan Data Paket (Menghubungkan ke Mobil di atas)
        // Kita ambil contoh dari gambar Tiga Sekawan yang Anda kirim tadi
        
        PaketWisata::create([
            'car_id'     => $avanza->id,
            'nama_paket' => 'Paket 1',
            'destinasi'  => 'Taman Sari, Kraton, Museum Sonobudoyo, Gumuk Parangtritis, Obelix Sea View',
            'harga'      => 550000,
            'foto_url'   => 'https://i.ibb.co/YFzkY8M5/Kraton-Yogyakarta-Pagelaran.jpg'
        ]);

        PaketWisata::create([
            'car_id'     => $calya->id,
            'nama_paket' => 'Paket 4',
            'destinasi'  => 'Candi Borobudur, VW Safari, Lava Tour Merapi, Bhumi Merapi',
            'harga'      => 550000,
            'foto_url'   => 'https://i.ibb.co/xxxxx/jogja2.jpg'
        ]);

        PaketWisata::create([
            'car_id'     => $innova->id,
            'nama_paket' => 'Paket 13',
            'destinasi'  => 'Nepal Van Java, Suko Makmur, Candi Borobudur, VW Safari',
            'harga'      => 750000,
            'foto_url'   => 'https://i.ibb.co/xxxxx/jogja3.jpg'
        ]);
        
        // Tambahan Paket 9 agar data lebih banyak
        PaketWisata::create([
            'car_id'     => $hiace->id,
            'nama_paket' => 'Paket 9',
            'destinasi'  => 'Goa Pindul, Pantai Timang, Jungkwok Blue, Heha Sky',
            'harga'      => 600000,
            'foto_url'   => 'https://i.ibb.co/xxxxx/jogja4.jpg'
        ]);
    }
}