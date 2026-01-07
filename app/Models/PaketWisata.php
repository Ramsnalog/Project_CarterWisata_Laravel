<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketWisata extends Model
{
    use HasFactory;
    // Model PaketWisata.php
    protected $table = 'paket_wisata';
    protected $guarded = [];

    public function mobil() {
        return $this->belongsTo(DaftarMobil::class, 'car_id');
    }
}
