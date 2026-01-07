<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarMobil extends Model
{
    use HasFactory;
    // Model DaftarMobil.php
    protected $table = 'daftar_mobil'; // Karena nama tabel Anda manual
    protected $guarded = [];

    public function paketWisata() {
        return $this->hasMany(PaketWisata::class, 'car_id');
    }
}
