@extends('layouts.app')

@section('content')
<h2>Fitur Data Obat</h2>
<hr>

<h3 class="fw-bold text-dark">Stok Tersedia</h3>
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>Nama Obat</th>
            <th>Stok</th>
            <th>Harga</th>
        </tr>
    </thead>
    <tbody>
        @if(isset($stokTersedia) && count($stokTersedia) > 0)
            @foreach($stokTersedia as $o)
            <tr>
                <td>{{ $o->nama_obat }}</td>
                <td>{{ $o->stok }}</td>
                <td>Rp {{ number_format($o->harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        @else
            <tr>
                <td colspan="3" class="text-center text-muted">Tidak ada data stok obat tersedia</td>
            </tr>
        @endif
    </tbody>
</table>

<h3 class="fw-bold text-dark mt-5">Obat yang Sudah Dibeli (Terjual)</h3>
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>Nama Obat</th>
            <th>Jumlah Terjual</th>
        </tr>
    </thead>
    <tbody>
        @if(isset($sudahDibeli) && count($sudahDibeli) > 0)
            @foreach($sudahDibeli as $s)
            <tr>
                <td>{{ $s->nama_obat }}</td>
                <td>{{ $s->terjual }} pcs</td>
            </tr>
            @endforeach
        @else
            <tr>
                <td colspan="2" class="text-center text-muted">Belum ada data obat terjual</td>
            </tr>
        @endif
    </tbody>
</table>
@endsection