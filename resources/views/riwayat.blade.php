@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Riwayat Antrian & Keluhan Pasien</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    {{-- Tambahan notifikasi untuk fitur panggil/selesai status biar sinkron --}}
    @if(session('notif_status'))
        <div class="alert alert-info mt-3">{{ session('notif_status') }}</div>
    @endif

    <table class="table table-bordered bg-white mt-4">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nomor</th>
                <th>Keluhan</th>
                <th>Obat / Resep</th> <th>Status</th>
                <th>Aksi (Ubah Status)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($semuaAntrian as $index => $a)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $a->nama_pasien }}</td>
                <td>{{ $a->nomor_antrian }}</td>
                <td>{{ $a->keluhan ?? '-' }}</td>
                
                <td>
                    @if($a->jenis_pembelian == 'resep')
                        @if($a->foto_resep)
                            <a href="{{ asset('storage/' . $a->foto_resep) }}" target="_blank" class="btn btn-sm btn-info text-white fw-bold">
                                👁️ Lihat Resep
                            </a>
                        @else
                            <span class="text-muted small">Resep tidak diunggah</span>
                        @endif
                    @else
                        <div style="font-size: 13px;">
                            <span class="text-secondary fw-bold">Daftar Obat:</span><br>
                            <strong>{{ $a->nama_obat ?? 'Tidak ada obat' }}</strong>
                        </div>
                    @endif
                </td>

                <td>
                    @if($a->status == 'Selesai')
                        <span class="badge bg-success">Selesai</span>
                    @elseif($a->status == 'Diproses')
                        <span class="badge bg-warning text-dark">Diproses</span>
                    @else
                        <span class="badge bg-secondary">Pending</span>
                    @endif
                </td>
                <td>
                    @if($a->status == 'Pending')
                        <a href="/riwayat/panggil/{{ $a->id }}" class="btn btn-sm btn-warning">Panggil / Proses</a>
                    @endif
                    
                    @if($a->status == 'Diproses')
                        <a href="/riwayat/selesai/{{ $a->id }}" class="btn btn-sm btn-success fw-bold">
                            ✔️ Selesai Periksa
                        </a>
                    @endif

                    @if($a->status == 'Selesai')
                        <button class="btn btn-sm btn-light" disabled>Done</button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection