<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit (opsional, untuk memastikan sinkron ke tabel obats)
    protected $table = 'obats';

    // Daftarkan semua kolom database agar diizinkan menyimpan & mengubah data
    protected $fillable = [
        'nama_obat',
        'stok',
        'harga',
        'deskripsi',
        'terjual' // <-- Kolom baru yang barusan Anda buat di phpMyAdmin wajib ada di sini
    ];
}