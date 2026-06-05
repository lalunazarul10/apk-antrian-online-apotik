@extends('layouts.app')

@section('content')
<h2>Fitur Data Obat</h2>
<hr>

<h4 class="text-success mt-4">Stok Tersedia</h4>
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>Nama Obat</th><th>Stok</th><th>Harga</th></tr>
    </thead>
    <tbody>
        @foreach($stokTersedia as $o)
        <tr><td>{{ $o->nama_obat }}</td><td>{{ $o->stok }}</td><td>Rp {{ number_format($o->harga) }}</td></tr>
        @endforeach
    </tbody>
</table>

<h4 class="text-danger mt-4">Obat yang Sudah Dibeli (Terjual)</h4>
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>Nama Obat</th><th>Jumlah Terjual</th></tr>
    </thead>
    <tbody>
        @foreach($sudahDibeli as $s)
        <tr><td>{{ $s->nama_obat }}</td><td>{{ $s->terjual }} pcs</td></tr>
        @endforeach
    </tbody>
</table>
@endsection