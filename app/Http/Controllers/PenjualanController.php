<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Obat;

class PenjualanController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('penjualan.index', compact('obats'));
    }

    public function store(Request $request)
    {
        $penjualan = Penjualan::create([
            'total_harga' => $request->total_harga,
            'nama_pembeli' => $request->nama_pembeli,
        ]);

        foreach ($request->obat_id as $key => $id) {

            $obat = Obat::find($id);

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'obat_id' => $id,
                'qty' => $request->qty[$key],
                'harga' => $obat->harga,
            ]);

            
            $obat->stok = $obat->stok - $request->qty[$key];
            $obat->save();
        }

        return redirect('/riwayat');
    }

    public function riwayat()
    {
        $penjualans = Penjualan::latest()->get();

        return view('riwayat.index', compact('penjualans'));
    }

    
    public function show($id)
    {
        $penjualan = Penjualan::with('details.obat')->findOrFail($id);

        return view('riwayat.show', compact('penjualan'));
    }
}