<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;
use App\Models\Obat;
use App\Models\Penjualan;

class ApotikController extends Controller
{
    // 1. HALAMAN ANTRIAN (Hanya input Form & Info Nomor)
    public function indexAntrian()
    {
        // Mengambil antrean terakhir untuk info pasien
        $antrianTerakhir = Antrian::latest()->first();
        return view('antrian', compact('antrianTerakhir'));
    }

    public function storeAntrian(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'keluhan' => 'required'
        ]);

        // Generate nomor antrean otomatis (Contoh: APT-001)
        $count = Antrian::count() + 1;
        $nomorAntrian = 'APT-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        Antrian::create([
            'nomor_antrian' => $nomorAntrian,
            'nama_pasien' => $request->nama_pasien,
            'keluhan' => $request->keluhan,
            'status' => 'Pending'
        ]);

        return redirect()->back()->with('success', 'Nomor antrean berhasil diambil!');
    }

    // 2. HALAMAN DATA OBAT
    public function indexObat()
    {
        $stokTersedia = Obat::where('stok', '>', 0)->get();
        $sudahDibeli = Obat::where('terjual', '>', 0)->get();

        return view('data_obat', compact('stokTersedia', 'sudahDibeli'));
    }

    // 3. HALAMAN PENJUALAN
    public function indexPenjualan()
    {
        $penjualan = Penjualan::latest()->get();
        return view('penjualan', compact('penjualan'));
    }

    // 4. HALAMAN RIWAYAT (Sisi Admin)
    public function indexRiwayat()
    {
        $semuaAntrian = Antrian::orderBy('id', 'desc')->get();
        return view('riwayat', compact('semuaAntrian'));
    }

    public function updateStatus($id, $status)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->update(['status' => $status]);

        return redirect()->back()->with('success', 'Status antrean berhasil diperbarui!');
    }
}