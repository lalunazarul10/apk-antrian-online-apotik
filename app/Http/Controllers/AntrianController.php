<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;
use App\Models\Obat;
use App\Models\Penjualan;
use Carbon\Carbon;
use App\Models\DetailPenjualan;

class AntrianController extends Controller
{
    // =========================================================================
    // 1. FITUR ANTRIAN (Sisi Pasien)
    // =========================================================================
    public function index()
    {
        $hariIni = Carbon::today()->toDateString();

        $antrianAktif = Antrian::whereDate('created_at', $hariIni)
            ->whereIn('status', ['Pending', 'Diproses'])
            ->orderBy('id')
            ->get();

        foreach ($antrianAktif as $index => $pasien) {
            $pasien->estimasi_tunggu = $index * 10;
        }

        $obats = Obat::where('stok', '>', 0)->get();

        return view('antrian', compact('antrianAktif', 'obats'));
    }

   public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'jenis_pembelian' => 'required',
            'foto_resep' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_obat' => 'nullable|array',
            'nama_obat.*' => 'nullable|string',
            'jumlah' => 'nullable|array',
            'jumlah.*' => 'nullable|integer|min:1',
            'keluhan' => 'nullable'
        ]);

        $hariIni = Carbon::today()->toDateString();

        $antrianTerakhir = Antrian::whereDate('created_at', $hariIni)
            ->latest()
            ->first();

        $nomorBaru = $antrianTerakhir
            ? ((int) substr($antrianTerakhir->nomor_antrian, 4)) + 1
            : 1;

        $nomor = 'APT-' . str_pad($nomorBaru, 3, '0', STR_PAD_LEFT);

        $fotoResep = null;
        if ($request->hasFile('foto_resep')) {
            $fotoResep = $request->file('foto_resep')->store('resep', 'public');
        }

        // =========================================================================
        // PERBAIKAN: GABUNGKAN NAMA DAN JUMLAH OBAT SUPAYA TIDAK ERROR INT
        // =========================================================================
        $arrayObatText = null;
        $totalBanyaknyaObat = 0; // Menggantikan teks gabungan agar tetap berupa angka murni (INT)

        if ($request->jenis_pembelian == 'tanpa_resep' && $request->has('nama_obat')) {
            $gabungNamaDanQty = [];

            foreach ($request->nama_obat as $index => $obatId) {
                if (!empty($obatId)) {
                    $dataObat = Obat::find($obatId);
                    if ($dataObat) {
                        $qty = $request->jumlah[$index] ?? 1;
                        
                        // Satukan format menjadi teks: "Nama Obat (Jumlah Qty)"
                        $gabungNamaDanQty[] = $dataObat->nama_obat . " (" . $qty . " Pcs)";
                        
                        // Tambahkan jumlahnya ke total hitungan item
                        $totalBanyaknyaObat += $qty;
                    }
                }
            }

            if (!empty($gabungNamaDanQty)) {
                // Menghasilkan string: "Paracetamol (2 Pcs), Amoxicillin (1 Pcs)"
                $arrayObatText = implode(', ', $gabungNamaDanQty);
            }
        }

        // Simpan data langsung ke database
        $antrian = Antrian::create([
            'nomor_antrian'     => $nomor,
            'nama_pasien'       => $request->nama_pasien,
            'jenis_pembelian'   => $request->jenis_pembelian,
            'foto_resep'        => $fotoResep,
            'nama_obat'         => $arrayObatText,       // Kolom teks yang menyimpan detail nama & jumlah
            'jumlah'            => $totalBanyaknyaObat,  // Kolom INT diisi dengan angka total (Aman dari error!)
            'keluhan'           => $request->keluhan,
            'status'            => 'Pending'
        ]);

        return redirect('/antrian')->with([
            'success'     => 'Nomor antrean berhasil diambil!',
            'nomor_baru'  => $antrian->nomor_antrian,
            'nama_baru'   => $antrian->nama_pasien,
            'status_baru' => $antrian->status
        ]);
    }
    // =========================================================================
    // =========================================================================
    // 2. FITUR DATA OBAT
    // =========================================================================
    public function indexObat()
    {
        // Mengambil semua data obat untuk stok
        $stokTersedia = Obat::all();
        
        // Mengambil data obat yang kolom 'terjual'-nya lebih dari 0
        $sudahDibeli = Obat::where('terjual', '>', 0)->get();

        // Mengarahkan ke file view data_obat.blade.php
        return view('data_obat', compact('stokTersedia', 'sudahDibeli'));
    }

    // =========================================================================
    // 3. FITUR PENJUALAN
    // =========================================================================
    public function indexPenjualan()
    {
        $penjualan = Penjualan::latest()->get();
        
        return view('penjualan', compact('penjualan'));
    }

    // =========================================================================
    // 4. FITUR RIWAYAT
    // =========================================================================
    // =========================================================================
    // 4. FITUR RIWAYAT (Sisi Admin - Kontrol Keluhan & Status)
    // =========================================================================
public function indexRiwayat()
{
    $hariIni = Carbon::today();

    $semuaAntrian = Antrian::whereDate('created_at', $hariIni)
        ->orderBy('id', 'desc')
        ->get();

    return view('riwayat', compact('semuaAntrian'));
}
    public function panggil($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->status = 'Diproses'; 
        $antrian->save();

        return redirect('/riwayat')->with('notif_status', 'Pasien dengan nomor ' . $antrian->nomor_antrian . ' (' . $antrian->nama_pasien . ') sekarang berstatus: DIPROSES!');
    }

    public function selesai($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->status = 'Selesai'; 
        $antrian->save();

        return redirect('/riwayat')->with('notif_status', 'Pelayanan sukses! Pasien ' . $antrian->nama_pasien . ' sekarang berstatus: SELESAI dan siap menebus obat!');
    }

    // =========================================================================
    // 5. FITUR TAMBAHAN
    // =========================================================================
    public function tambahPenjualan()
    {
        $pasienAktif = Antrian::whereIn('status', ['Diproses', 'Selesai'])->get();
        $obatTersedia = Obat::all(); 

        return view('tambah_penjualan', compact('pasienAktif', 'obatTersedia'));
    }

  public function simpanPenjualan(Request $request)
{
    $request->validate([
        'nama_pasien' => 'required',
        'id_obat' => 'required|array',
        'id_obat.*' => 'exists:obats,id',
        'jumlah' => 'required|array',
        'jumlah.*' => 'integer|min:1'
    ]);

    $grandTotal = 0;

    // Cek stok & hitung total
    foreach ($request->id_obat as $index => $idObat) {

        $obat = Obat::findOrFail($idObat);
        $qty = $request->jumlah[$index];

        if ($obat->stok < $qty) {
            return back()->with(
                'error',
                'Stok obat '.$obat->nama_obat.' tidak mencukupi.'
            );
        }

        $grandTotal += $obat->harga * $qty;
    }

    // Simpan nota
    $penjualan = Penjualan::create([
        'invoice' => 'INV-'.time(),
        'nama_pasien' => $request->nama_pasien,
        'total_harga' => $grandTotal,
        'status_pembayaran' => 'Belum Lunas'
    ]);

    // Simpan detail obat
    foreach ($request->id_obat as $index => $idObat) {

    $obat = Obat::findOrFail($idObat);
    $qty = $request->jumlah[$index];

    $detail = new DetailPenjualan();

    $detail->penjualan_id = $penjualan->id;
    $detail->obat_id = $obat->id;
    $detail->qty = $qty;
    $detail->subtotal = $obat->harga * $qty;

    $detail->save();
}

    return redirect('/penjualan')
        ->with('success', 'Nota pembayaran berhasil dibuat.');
}
public function konfirmasiPembayaran($id)
{
    $penjualan = Penjualan::with('detail.obat')->findOrFail($id);

    foreach ($penjualan->detail as $detail) {

        $obat = $detail->obat;

        if ($obat) {

            $obat->stok -= $detail->qty;
            $obat->terjual += $detail->qty;

            $obat->save();
        }
    }

    $penjualan->status_pembayaran = 'Lunas';
    $penjualan->save();

    return redirect('/penjualan')->with(
        'success',
        'Pembayaran berhasil dikonfirmasi.'
    );
}
public function dashboard()
{
    $totalObat = Obat::count();

    $totalPenjualan = Penjualan::count();

    $totalAntrian = Antrian::count();

    $obatHabis = Obat::where('stok', '<=', 0)->count();

    return view('dashboard', compact(
        'totalObat',
        'totalPenjualan',
        'totalAntrian',
        'obatHabis'
    ));
}
}