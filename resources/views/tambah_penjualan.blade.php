@extends('layouts.app')

@section('content')
<h2>Input Pembelian Obat Pasien</h2>

<div class="card p-4 mt-4" style="max-width: 600px;">
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="/penjualan/simpan" method="POST">
        @csrf
        
        <div class="mb-3">
            <label class="form-label font-weight-bold">Nama Pasien</label>
            <select name="nama_pasien" class="form-select" required>
                <option value="">-- Pilih Pasien --</option>
                @foreach($pasienAktif as $pasien)
                    <option value="{{ $pasien->nama_pasien }}">{{ $pasien->nomor_antrian }} - {{ $pasien->nama_pasien }}</option>
                @endforeach
            </select>
        </div>

        <div id="daftar-obat">

    <div class="row mb-3 item-obat">

        <div class="col-md-7">
            <label class="form-label">Pilih Obat</label>

            <select name="id_obat[]" class="form-select" required>
                <option value="">-- Pilih Obat --</option>

                @foreach($obatTersedia as $obat)
                    <option value="{{ $obat->id }}">
                        {{ $obat->nama_obat }}
                        (Stok: {{ $obat->stok }} | Rp {{ number_format($obat->harga) }})
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Jumlah</label>

            <input
                type="number"
                name="jumlah[]"
                class="form-control"
                min="1"
                required>
        </div>

        <div class="col-md-2 d-flex align-items-end">

            <button
                type="button"
                class="btn btn-danger hapus-obat">
                Hapus
            </button>

        </div>

    </div>

</div>

<button
type="button"
class="btn btn-primary mb-3"
id="tambah-obat">

+ Tambah Obat

</button>

<!-- Tambahkan ini -->
<button type="submit" class="btn btn-success w-100">
    Simpan Transaksi Pembelian
</button>

</form>
</div>

<script>
document.getElementById('tambah-obat').addEventListener('click', function(){

    let pertama = document.querySelector('.item-obat');

    let baru = pertama.cloneNode(true);

    baru.querySelector('select').selectedIndex = 0;
    baru.querySelector('input').value = '';

    document.getElementById('daftar-obat').appendChild(baru);

});

document.addEventListener('click', function(e){

    if(e.target.classList.contains('hapus-obat')){

        let semua = document.querySelectorAll('.item-obat');

        if(semua.length > 1){

            e.target.closest('.item-obat').remove();

        }

    }

});
</script>

@endsection