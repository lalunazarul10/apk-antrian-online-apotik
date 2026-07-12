@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Nota Pembayaran</h2>

        <a href="/penjualan/tambah" class="btn btn-primary">
            + Pembelian Obat Pasien
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($penjualan as $p)

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white d-flex justify-content-between">

            <div>
                <b>NOTA PEMBAYARAN</b>
            </div>

            <div>
                {{ $p->invoice }}
            </div>

        </div>

        <div class="card-body">

            <div class="row mb-3">

                <div class="col-md-6">
                    <strong>Nama Pasien</strong><br>
                    {{ $p->nama_pasien }}
                </div>

                <div class="col-md-6 text-end">
                    <strong>Tanggal</strong><br>
                    {{ $p->created_at->format('d-m-Y H:i') }}
                </div>

            </div>

            <table class="table table-bordered">

                <thead class="table-dark">

                    <tr>
                        <th>Obat</th>
                        <th width="120">Jumlah</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>{!! nl2br(str_replace(', ', "<br>", e($p->nama_obat))) !!}</td>
                        <td>{{ $p->jumlah }}</td>
                    </tr>

                </tbody>

            </table>

            <div class="text-end">

                <h4>
                    Total :
                    <span class="text-danger">
                        Rp {{ number_format($p->total_harga,0,',','.') }}
                    </span>
                </h4>

            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    @if($p->status_pembayaran=="Belum Lunas")

                        <span class="badge bg-danger fs-6">
                            BELUM LUNAS
                        </span>

                    @else

                        <span class="badge bg-success fs-6">
                            LUNAS
                        </span>

                    @endif

                </div>

                <div>

                    @if($p->status_pembayaran=="Belum Lunas")

                        <a href="/penjualan/konfirmasi/{{ $p->id }}"
                           class="btn btn-success">

                            Konfirmasi Pembayaran

                        </a>

                    @else

                        <button class="btn btn-secondary" disabled>

                            Obat Sudah Bisa Diserahkan

                        </button>

                    @endif

                </div>

            </div>

        </div>

    </div>

    @empty

        <div class="alert alert-info">

            Belum ada transaksi.

        </div>

    @endforelse

</div>
@endsection