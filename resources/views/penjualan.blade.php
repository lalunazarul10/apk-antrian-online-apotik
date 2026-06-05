@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Transaksi Penjualan Obat</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-4 mb-3">
        <a href="/penjualan/tambah" class="btn btn-primary fw-bold">
            Pembelian Obat Pasien
        </a>
    </div>

    <div class="card bg-white shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 80px;" class="text-center">No</th>
                        <th>Nama Pasien</th>
                        <th>Nama Obat</th>
                        <th class="text-center">Jumlah Beli</th>
                        <th class="text-end">Total Harga</th>
                        <th class="text-center">Tanggal Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualan as $index => $p)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $p->nama_pasien }}</td>
                        <td>{{ $p->nama_obat }}</td>
                        <td class="text-center">{{ $p->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $p->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada riwayat transaksi penjualan obat hari ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection