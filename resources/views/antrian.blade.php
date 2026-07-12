@extends('layouts.app')

@section('content')
<div class="container-fluid px-2">
    
    <h2 class="text-white fw-bold mb-4">Antrian Online Apotik</h2>

    @if(session('notif_status'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <strong>Notifikasi:</strong> {{ session('notif_status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card p-4 mb-4" style="background-color: rgba(30, 30, 47, 0.95) !important; border: 1px solid #2b2b40; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <form action="/antrian" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <input type="text" name="nama_pasien" class="form-control bg-dark text-white border-secondary" placeholder="Nama Pasien" value="{{ old('nama_pasien') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-white">Jenis Pembelian</label>
                <div class="form-check text-white mb-2">
                    <input type="radio" class="form-check-input" name="jenis_pembelian" value="resep" id="resep" required>
                    <label class="form-check-label" for="resep">Dengan Resep Dokter</label>
                </div>
                <div class="form-check text-white">
                    <input type="radio" class="form-check-input" name="jenis_pembelian" value="tanpa_resep" id="tanpa_resep">
                    <label class="form-check-label" for="tanpa_resep">Tanpa Resep Dokter</label>
                </div>
            </div>

            <div id="formResep" class="mb-3" style="display:none;">
                <label class="form-label fw-bold text-white">Upload Foto Resep</label>
                <input type="file" name="foto_resep" class="form-control bg-dark text-white border-secondary">
            </div>

            <div id="formTanpaResep" style="display:none;" class="mb-3">
                <label class="form-label fw-bold text-white mb-2">Pilih Obat & Jumlah</label>
                
                <div id="daftarObat">
                    <div class="row g-2 mb-2 obat-item align-items-center">
                        <div class="col-md-6">
                            <select name="nama_obat[]" class="form-select pilih-obat bg-dark text-white border-secondary">
                                <option value="">-- Pilih Obat --</option>
                                @if(isset($obats))
                                    @foreach($obats as $obat)
                                        <option value="{{ $obat->id }}">
                                            {{ $obat->nama_obat }} (Stok: {{ $obat->stok }} | Rp. {{ number_format($obat->harga,0,',','.') }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="jumlah[]" class="form-control bg-dark text-white border-secondary" placeholder="Jumlah" min="1" value="1">
                        </div>
                        <div class="col-md-3" id="aksiTombol">
                            <button type="button" id="tambahObat" class="btn btn-success w-100 fw-bold">+ Tambah Obat</button>
                        </div>
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <textarea name="keluhan" class="form-control bg-dark text-white border-secondary" placeholder="Keluhan / Catatan" rows="3"></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mt-2">Ambil Antrian</button>
        </form>
    </div>

    <div class="card shadow-sm border-0 mt-4" style="background-color: rgba(30, 30, 47, 0.95) !important; border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0 fw-bold">Daftar Antrean Aktif & Estimasi Waktu Tunggu</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover table-striped m-0 align-middle">
                    <thead>
                        <tr>
                            <th>No. Antrian</th>
                            <th>Nama Pasien</th>
                            <th>Status</th>
                            <th>Estimasi Waktu Tunggu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($antrianAktif) && $antrianAktif->count() > 0)
                            @foreach($antrianAktif as $pasien)
                            <tr>
                                <td>{{ $pasien->nomor_antrian }}</td>
                                <td>{{ $pasien->nama_pasien }}</td>
                                <td>
                                    @if($pasien->status == 'Diproses')
                                        <span class="badge bg-success">Diproses</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pasien->estimasi_tunggu == 0)
                                        <span class="text-success fw-bold">Sedang/Akan Dilayani</span>
                                    @else
                                        <span class="text-info fw-bold">± {{ $pasien->estimasi_tunggu }} Menit</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Tidak ada antrean aktif</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const resep = document.getElementById('resep');
    const tanpaResep = document.getElementById('tanpa_resep');
    const formResep = document.getElementById('formResep');
    const formTanpaResep = document.getElementById('formTanpaResep');

    if (resep && tanpaResep && formResep && formTanpaResep) {
        const inputFotoResep = formResep.querySelector('input[name="foto_resep"]');
        const selectObatPertama = formTanpaResep.querySelector('.pilih-obat');

        resep.addEventListener('change', function () {
            formResep.style.display = 'block';
            formTanpaResep.style.display = 'none';
            if (inputFotoResep) inputFotoResep.setAttribute('required', 'required');
            if (selectObatPertama) selectObatPertama.removeAttribute('required');
        });

        tanpaResep.addEventListener('change', function () {
            formResep.style.display = 'none';
            formTanpaResep.style.display = 'block';
            if (inputFotoResep) inputFotoResep.removeAttribute('required');
            if (selectObatPertama) selectObatPertama.setAttribute('required', 'required');
        });
    }

    initSelect2('.pilih-obat');

    const tombolTambah = document.getElementById('tambahObat');
    const daftarObat = document.getElementById('daftarObat');

    if (tombolTambah && daftarObat) {
        tombolTambah.addEventListener('click', function (e) {
            e.preventDefault(); 

            // Mengkloning baris pertama obat secara murni tanpa merusak script Laravel
            const barisPertama = daftarObat.querySelector('.obat-item');
            const newRow = barisPertama.cloneNode(true);
            
            // Reset nilai input dan select di baris baru
            const selectBaru = newRow.querySelector('select');
            const inputBaru = newRow.querySelector('input[type="number"]');
            
            if(selectBaru) selectBaru.value = "";
            if(inputBaru) inputBaru.value = "1";

            // Ubah tombol "+ Tambah Obat" menjadi tombol "Hapus" pada baris baru
            const kolomTombol = newRow.querySelector('#aksiTombol');
            if (kolomTombol) {
                kolomTombol.removeAttribute('id');
                kolomTombol.innerHTML = '<button type="button" class="btn btn-danger w-100 fw-bold hapusObat">Hapus</button>';
            }

            daftarObat.appendChild(newRow);

            if (typeof $ !== 'undefined' && $.fn.select2) {
                $(selectBaru).select2({
                    placeholder: '-- Pilih Obat --',
                    width: '100%'
                });
            }
        });
    }

    // Aksi Hapus Baris Obat
    if (daftarObat) {
        daftarObat.addEventListener('click', function (e) {
            if (e.target.classList.contains('hapusObat')) {
                const item = e.target.closest('.obat-item');
                if (item) {
                    item.remove();
                }
            }
        });
    }

    function initSelect2(selector) {
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $(selector).select2({
                placeholder: '-- Pilih Obat --',
                width: '100%'
            });
        }
    }
});
</script>
@endsection