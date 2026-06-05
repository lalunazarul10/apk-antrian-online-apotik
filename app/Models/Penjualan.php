<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    // Daftarkan semua kolom agar diizinkan menyimpan data oleh Laravel
    protected $fillable = [
        'nama_pasien',
        'nama_obat',
        'jumlah',
        'total_harga'
    ];
}