@extends('layouts.app')

@section('content')

<h2>Detail Riwayat</h2>

<p>Nama Pembeli: {{ $penjualan->nama_pembeli }}</p>

<table border="1" width="100%" cellpadding="10">

    <tr>
        <th>Obat</th>
        <th>Qty</th>
        <th>Harga</th>
    </tr>

    @foreach($penjualan->details as $d)

    <tr>
        <td>{{ $d->obat->nama_obat }}</td>
        <td>{{ $d->qty }}</td>
        <td>Rp {{ number_format($d->harga) }}</td>
    </tr>

    @endforeach

</table>

@endsection