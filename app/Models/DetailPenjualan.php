<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Obat;

class DetailPenjualan extends Model
{
    protected $fillable = [
        'penjualan_id',
        'obat_id',
        'qty',
        'harga',
    ];

    // 🔥 relasi ke obat
    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }

    // 🔥 relasi ke penjualan (opsional tapi bagus)
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}