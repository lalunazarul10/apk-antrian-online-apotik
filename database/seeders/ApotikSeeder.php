<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Obat;
use App\Models\Antrian;
use App\Models\Penjualan;

class ApotikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Mengisi Data Obat Otomatis
        $obat1 = Obat::create([
            'nama_obat' => 'Paracetamol 500mg',
            'stok' => 50,
            'harga' => 5000,
            'terjual' => 15
        ]);

        $obat2 = Obat::create([
            'nama_obat' => 'Amoxicillin 500mg',
            'stok' => 30,
            'harga' => 8000,
            'terjual' => 10
        ]);

        Obat::create([
            'nama_obat' => 'Promag Tab',
            'stok' => 20,
            'harga' => 9000,
            'terjual' => 0
        ]);

        // 2. Mengisi Data Antrean & Riwayat Otomatis
        Antrian::create([
            'nomor_antrian' => 'APT-001',
            'nama_pasien' => 'Lalu Nazarul',
            'keluhan' => 'Demam dan flu berat',
            'status' => 'Selesai'
        ]);

        Antrian::create([
            'nomor_antrian' => 'APT-002',
            'nama_pasien' => 'Riky WD',
            'keluhan' => 'Sakit kepala sebelah (Migrain)',
            'status' => 'Diproses'
        ]);

        // 3. Mengisi Data Hasil Penjualan Otomatis
        // (Gunakan nama_obat atau id_obat sesuai dengan struktur migration Penjualan Anda)
        Penjualan::create([
            'nama_pasien' => 'Lalu Nazarul',
            'nama_obat' => 'Paracetamol 500mg', // atau 'id_obat' => $obat1->id jika pakai foreignId
            'jumlah' => 2,
            'total_harga' => 10000
        ]);

        Penjualan::create([
            'nama_pasien' => 'Riky WD',
            'nama_obat' => 'Amoxicillin 500mg', // atau 'id_obat' => $obat2->id jika pakai foreignId
            'jumlah' => 1,
            'total_harga' => 8000
        ]);
    }
}