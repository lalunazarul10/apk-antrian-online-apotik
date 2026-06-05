<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Antrian;
use App\Models\Obat;
use App\Models\Penjualan;
use Carbon\Carbon; // Ditambahkan untuk kebutuhan reset nomor antrean otomatis setiap hari

class AntrianController extends Controller
{
    // =========================================================================
    // 1. FITUR ANTRIAN (Sisi Pasien) - UPDATE: Estimasi Waktu Tunggu & Reset Harian
    // =========================================================================
    public function index()
    {
        // Ambil tanggal hari ini (Format: YYYY-MM-DD)
        $hariIni = Carbon::today()->toDateString();

        // Ambil semua antrian aktif hari ini untuk kalkulasi waktu tunggu pasien
        $antrianAktif = Antrian::whereDate('created_at', $hariIni)
                                ->whereIn('status', ['Pending', 'Diproses'])
                                ->orderBy('id', 'asc')
                                ->get();

        // Hitung estimasi waktu tunggu (Antrean terdepan = 0 menit, berikutnya kelipatan 10 menit)
        foreach ($antrianAktif as $index => $pasien) {
            $pasien->estimasi_tunggu = $index * 10;
        }

        return view('antrian', compact('antrianAktif')); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'keluhan' => 'required'
        ]);

        $hariIni = Carbon::today()->toDateString();

        // Cari antrian terakhir khusus di HARI INI saja
        $antrianTerakhir = Antrian::whereDate('created_at', $hariIni)
                                  ->orderBy('id', 'desc')
                                  ->first();

        if ($antrianTerakhir) {
            // Ambil angka asli dari nomor antrean terakhir (misal dari APT-004 mengambil angka 4)
            $angkaTerakhir = (int) substr($antrianTerakhir->nomor_antrian, 4);
            $nomorBaru = $angkaTerakhir + 1;
        } else {
            // JIKA HARI INI BELUM ADA ANTRIAN SAMA SEKALI, OTOMATIS RESET MULAI DARI 1
            $nomorBaru = 1;
        }

        $nomor = 'APT-' . str_pad($nomorBaru, 3, '0', STR_PAD_LEFT);

        $antrian = Antrian::create([
            'nomor_antrian' => $nomor,
            'nama_pasien' => $request->nama_pasien,
            'keluhan' => $request->keluhan,
            'status' => 'Pending' 
        ]);

        // Cukup kembalikan info nomor baru. Daftar tabel di bawahnya otomatis 
        // akan di-handle dengan bersih oleh fungsi index() setelah redirect ini selesai.
        return redirect('/antrian')->with([
            'success' => 'Nomor antrean berhasil diambil!',
            'nomor_baru' => $antrian->nomor_antrian,
            'nama_baru' => $antrian->nama_pasien,
            'status_baru' => $antrian->status
        ]);
    }

    // =========================================================================
    // 2. FITUR DATA OBAT (Stok Tersedia vs Sudah Dibeli) - UPDATE: Obat Habis Tetap Muncul
    // =========================================================================
    public function indexObat()
    {
        // Menggunakan Obat::all() agar obat yang stoknya 0 (habis) tetap tampil di tabel
        $stokTersedia = Obat::all();
        $sudahDibeli = Obat::where('terjual', '>', 0)->get();

        return view('data_obat', compact('stokTersedia', 'sudahDibeli'));
    }

    // =========================================================================
    // 3. FITUR PENJUALAN (Menampilkan Hasil Transaksi Pasien)
    // =========================================================================
    public function indexPenjualan()
    {
        $penjualan = Penjualan::latest()->get();
        
        return view('penjualan', compact('penjualan'));
    }

    // =========================================================================
    // 4. FITUR RIWAYAT (Sisi Admin - Kontrol Keluhan & Status) - UPDATE: Sistem Notifikasi
    // =========================================================================
    public function indexRiwayat()
    {
        $semuaAntrian = Antrian::orderBy('id', 'desc')->get();
        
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
    // 5. FITUR TAMBAHAN: PROSES PEMBELIAN OBAT PASIEN BARU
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
            'id_obat' => 'required',
            'jumlah' => 'required|integer|min:1'
        ]);

        $obat = Obat::findOrFail($request->id_obat);

        if ($obat->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok obat tidak mencukupi! Sisa stok saat ini: ' . $obat->stok);
        }

        $totalHarga = $obat->harga * $request->jumlah;

        Penjualan::create([
            'nama_pasien' => $request->nama_pasien,
            'nama_obat' => $obat->nama_obat,
            'jumlah' => $request->jumlah,
            'total_harga' => $totalHarga
        ]);

        $obat->stok = $obat->stok - $request->jumlah;
        $obat->terjual = $obat->terjual + $request->jumlah;
        $obat->save();

        return redirect('/penjualan')->with('success', 'Transaksi pembelian obat pasien berhasil disimpan!');
    }
}