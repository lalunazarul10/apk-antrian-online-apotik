<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\Antrian;

class DashboardController extends Controller
{
    public function index()
    {
        // Total jenis obat
        $totalObat = Obat::count();

        // Total transaksi penjualan
        $totalPenjualan = Penjualan::count();

        // Total antrian yang belum selesai
        $totalAntrian = Antrian::whereIn('status', ['Pending', 'Diproses'])->count();

        // Obat dengan stok habis
        $obatHabis = Obat::where('stok', 0)->count();

        return view('dashboard', compact(
            'totalObat',
            'totalPenjualan',
            'totalAntrian',
            'obatHabis'
        ));
    }
}