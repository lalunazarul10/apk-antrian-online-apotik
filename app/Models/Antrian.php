<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    // Ini adalah baris paling penting untuk mengizinkan input data dari form!
    protected $fillable = [
        'nomor_antrian',
        'nama_pasien',
        'keluhan',
        'status',
    ];
}