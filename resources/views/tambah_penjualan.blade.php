@extends('layouts.app')

@section('content')
<h2>Input Pembelian Obat Pasien</h2>

<div class="card p-4 mt-4" style="max-width: 600px;">
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="/penjualan/simpan" method="POST">
        @csrf
        
        <div class="mb-3">
            <label class="form-label font-weight-bold">Nama Pasien</label>
            <select name="nama_pasien" class="form-select" required>
                <option value="">-- Pilih Pasien --</option>
                @foreach($pasienAktif as $pasien)
                    <option value="{{ $pasien->nama_pasien }}">{{ $pasien->nomor_antrian }} - {{ $pasien->nama_pasien }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label font-weight-bold">Pilih Obat</label>
            <select name="id_obat" class="form-select" required>
                <option value="">-- Pilih Obat --</option>
                @foreach($obatTersedia as $obat)
                    <option value="{{ $obat->id }}">
                        {{ $obat->nama_obat }} (Stok: {{ $obat->stok }} | Rp. {{ number_format($obat->harga) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label font-weight-bold">Jumlah Beli</label>
            <input type="number" name="jumlah" class="form-control" min="1" placeholder="Masukkan jumlah obat" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Simpan Transaksi Pembelian</button>
    </form>
</div>
@endsection