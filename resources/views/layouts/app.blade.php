<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotik Online</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>

    html, body{
    height:100%;
}

body{
    margin:0;
    font-family:Arial;

    background:url('/img/rul.jpg') no-repeat center center fixed;
    background-size:cover;
}

/* Sidebar */
.sidebar{
    min-height:100vh;
    background:rgba(0,0,0,0.85);
    color:white;
}

.sidebar a{
    color:white !important;
    text-decoration:none;
    padding:12px 15px;
    display:block;
    border-radius:6px;
    margin-bottom:5px;
    transition:0.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:rgba(255,255,255,0.2);
}

/* Area Content */
.content-box{
    background:rgba(0,0,0,0.75);
    padding:20px;
    border-radius:15px;
    color:white;
    min-height:95vh;
}

/* Card Dashboard */
.card{
    background:#111827;
    color:white;
    border:none;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.4);
}

/* Tabel */
table{
    width:100%;
    background:#111827;
    color:white;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#000;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #374151;
}

/* Form */
input,
textarea,
select{
    background:#1f2937 !important;
    color:white !important;
    border:1px solid #374151 !important;
}

input::placeholder,
textarea::placeholder{
    color:#d1d5db;
}

/* Tombol */
.btn-primary{
    background:#2563eb;
    border:none;
}

.btn-success{
    background:#16a34a;
    border:none;
}

.btn-danger{
    border:none;
}
/* Select2 */
.select2-container {
    width: 100% !important;
}

.select2-container--default .select2-selection--single {
    height: 38px;
    padding-top: 4px;
    border: 1px solid #374151;
    background: #1f2937;
    color: white;
}

.select2-container--default .select2-selection__rendered {
    color: white;
}

.select2-dropdown {
    background: #1f2937;
    color: white;
}

.select2-results__option {
    color: white;
}

</style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-3">
            <h4 class="mb-4 pt-2">Apotik Online</h4>
            <nav class="nav flex-column">

    <a class="{{ Request::is('antrian') ? 'active' : '' }}" href="/antrian">
        📋 Antrian
    </a>

    <a class="{{ Request::is('data-obat') ? 'active' : '' }}"
   href="{{ url('/data-obat') }}">
    💊 Data Obat
</a>

    <a class="{{ Request::is('penjualan') ? 'active' : '' }}" href="/penjualan">
        💰 Penjualan
    </a>

    <a class="{{ Request::is('riwayat') ? 'active' : '' }}" href="/riwayat">
        📜 Riwayat
    </a>

    <hr class="text-white">

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button
            type="submit"
            class="btn btn-danger w-100 mt-2">
            Logout
        </button>
    </form>

</nav>
        </div>
        <div class="col-md-10 p-4">
            @yield('content')
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function () {
    $('.pilih-obat').select2({
        placeholder: '-- Pilih Obat --',
        width: '100%'
    });
});
</script>

</body>
</html>