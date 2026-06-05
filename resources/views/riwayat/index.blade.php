@extends('layouts.app')

@section('content')

<h2>Riwayat Penjualan</h2>

<table border="1" width="100%" cellpadding="10">

    <tr>
        <th>No</th>
        <th>Nama Pembeli</th>
        <th>Total</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    @foreach($penjualans as $p)

    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $p->nama_pembeli }}</td>
        <td>Rp {{ number_format($p->total_harga) }}</td>
        <td>{{ $p->created_at }}</td>

        <td>
            <a href="/riwayat/{{ $p->id }}">Lihat Detail</a>
        </td>
    </tr>

    @endforeach

</table>

@endsection