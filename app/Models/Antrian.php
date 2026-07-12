<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    protected $fillable = [

        'nomor_antrian',

        'nama_pasien',

        'jenis_pembelian',

        'foto_resep',

        'nama_obat',

        'jumlah',

        'keluhan',

        'status'

    ];

    // Relasi ke tabel penjualan
    public function penjualan()
    {
        return $this->hasOne(Penjualan::class);
    }
}