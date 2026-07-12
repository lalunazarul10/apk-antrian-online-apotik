@extends('layouts.app')

@section('content')

<h1 class="text-center mb-4">Dashboard Apotik</h1>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;">

    <div class="card dashboard-card">
    <h3>Total Obat</h3>
    <h1>{{ $totalObat }}</h1>
</div>

<div class="card dashboard-card">
    <h3>Total Penjualan</h3>
    <h1>{{ $totalPenjualan }}</h1>
</div>

<div class="card dashboard-card">
    <h3>Total Antrian</h3>
    <h1>{{ $totalAntrian }}</h1>
</div>

<div class="card dashboard-card">
    <h3>Obat Habis</h3>
    <h1>{{ $obatHabis }}</h1>
</div>
</div>

<style>

.dashboard-card{
    height:180px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;

    background:rgba(0,0,0,0.8);
    color:white;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

.dashboard-card h3{
    margin-bottom:15px;
    font-size:18px;
}

.dashboard-card h1{
    font-size:50px;
    font-weight:bold;
    margin:0;
}

</style>

@endsection