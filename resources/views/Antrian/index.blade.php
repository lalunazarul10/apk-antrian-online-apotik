<!DOCTYPE html>
<html>
<head>
    <title>Antrian Apotik</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f3f4f6;
        }

        .container{
            display:flex;
        }

        /* SIDEBAR */
        .sidebar{
            width:220px;
            background:#2563eb;
            min-height:100vh;
            color:white;
            padding:20px;
        }

        .sidebar h2{
            margin-bottom:30px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:10px;
            margin:5px 0;
            border-radius:6px;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        /* CONTENT */
        .content{
            flex:1;
            padding:20px;
        }

        /* FORM CARD */
        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
            margin-bottom:20px;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-top:10px;
            margin-bottom:10px;
            border:1px solid #ddd;
            border-radius:6px;
        }

        button{
            padding:10px 15px;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }

        .btn{
            background:#2563eb;
            color:white;
        }

        /* TABLE */
        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            border-radius:10px;
            overflow:hidden;
        }

        th{
            background:#2563eb;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            border-bottom:1px solid #eee;
            text-align:center;
        }

        .badge-menunggu{
            color:orange;
            font-weight:bold;
        }

        .badge-dipanggil{
            color:blue;
            font-weight:bold;
        }

        .badge-selesai{
            color:green;
            font-weight:bold;
        }

        .btn-panggil{
            background:orange;
            color:white;
        }

        .btn-selesai{
            background:green;
            color:white;
        }

    </style>

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Apotik Online</h2>

        <a href="/">Dashboard</a>
        <a href="/obat">Data Obat</a>
        <a href="/penjualan">Penjualan</a>
        <a href="/antrian">Antrian</a>
        <a href="/riwayat">Riwayat</a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <h1>Antrian Online Apotik</h1>

        <!-- FORM AMBIL ANTRIAN -->
        <div class="card">

            <form action="/antrian/store" method="POST">
                @csrf

                <input type="text" name="nama" placeholder="Nama Pasien" required>

                <textarea name="keluhan" placeholder="Keluhan"></textarea>

                <button class="btn">Ambil Antrian</button>

            </form>

        </div>

        <!-- TABLE ANTRIAN -->
        <table>

            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nomor</th>
                <th>Keluhan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            @foreach($antrians as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->nomor_antrian }}</td>
                <td>{{ $item->keluhan }}</td>

                <td>
                    @if($item->status == 'menunggu')
                        <span class="badge-menunggu">Menunggu</span>

                    @elseif($item->status == 'dipanggil')
                        <span class="badge-dipanggil">Dipanggil</span>

                    @else
                        <span class="badge-selesai">Selesai</span>
                    @endif
                </td>

                <td>

                    @if($item->status == 'menunggu')

                        <form action="/antrian/{{ $item->id }}/panggil" method="POST">
                            @csrf
                            <button class="btn-panggil">Panggil</button>
                        </form>

                    @elseif($item->status == 'dipanggil')

                        <form action="/antrian/{{ $item->id }}/selesai" method="POST">
                            @csrf
                            <button class="btn-selesai">Selesai</button>
                        </form>

                    @else
                        <button disabled>Done</button>
                    @endif

                </td>

            </tr>

            @endforeach

        </table>

    </div>

</div>

</body>
</html>