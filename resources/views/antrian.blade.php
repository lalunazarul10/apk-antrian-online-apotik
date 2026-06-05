@extends('layouts.app')

@section('content')
<h2>Antrian Online Apotik</h2>

@if(session('notif_status'))
    <div class="alert alert-success alert-dismissible fade show mt-3 shadow-sm border-start border-success border-4" role="alert">
        <div class="d-flex align-items-center">
            <span class="fs-4 me-2">🔔</span>
            <div>
                <strong>Notifikasi Sistem:</strong> {{ session('notif_status') }}
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card p-4 mb-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="/antrian" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="nama_pasien" class="form-control" placeholder="Nama Pasien" required>
        </div>
        <div class="mb-3">
            <textarea name="keluhan" class="form-control" placeholder="Keluhan" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Ambil Antrian</button>
    </form>
</div>

@if(session('nomor_baru'))
<div class="card p-4 text-center border-primary text-primary mb-4" style="max-width: 400px; background-color: #eef2ff;">
    <h5>Nomor Antrean Anda:</h5>
    <h1 class="display-3 fw-bold text-primary">{{ session('nomor_baru') }}</h1>
    <p class="mb-0 text-dark">Nama: <strong>{{ session('nama_baru') }}</strong></p>
    <span class="badge bg-warning text-dark mt-2" style="font-size: 1rem;">Status: {{ ucfirst(session('status_baru')) }}</span>
    <small class="text-muted d-block mt-3">*Silakan foto atau screenshot layar ini sebagai bukti antrean Anda.</small>
</div>
@endif

<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-primary text-white py-3">
        <h5 class="mb-0 fw-bold"> Daftar Antrean Aktif & Estimasi Waktu Tunggu</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Antrian</th>
                        <th>Nama Pasien</th>
                        <th>Status</th>
                        <th class="pe-4">Estimasi Waktu Tunggu</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- PERBAIKAN: Langsung looping dari variabel $antrianAktif yang dikirim oleh Controller --}}
                    @if(isset($antrianAktif) && $antrianAktif->count() > 0)
                        @foreach($antrianAktif as $pasien)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">{{ $pasien->nomor_antrian }}</td>
                            <td class="fw-semibold text-secondary">{{ $pasien->nama_pasien }}</td>
                            <td>
                                @if($pasien->status == 'Diproses')
                                    <span class="badge bg-success px-3 py-2">Diproses</span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @endif
                            </td>
                            <td class="pe-4">
                                @if($pasien->estimasi_tunggu == 0)
                                    <span class="text-success fw-bold">
                                        ⚡ Sedang/Akan Dilayani
                                    </span>
                                @else
                                    <span class="text-danger fw-bold">
                                        ⏱️ ± {{ $pasien->estimasi_tunggu }} Menit
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted fw-semibold">
                                Tidak ada antrean aktif saat ini. Semua pelayanan selesai!
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection