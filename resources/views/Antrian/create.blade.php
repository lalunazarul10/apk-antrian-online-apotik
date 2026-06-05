<!DOCTYPE html>
<html>
<head>
    <title>Ambil Antrian</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
            padding:30px;
        }

        form{
            background:white;
            padding:20px;
            width:400px;
            margin:auto;
            border-radius:10px;
        }

        input,textarea{
            width:100%;
            padding:10px;
            margin-bottom:10px;
        }

        button{
            background:#2563eb;
            color:white;
            border:none;
            padding:10px;
            width:100%;
        }
    </style>
</head>
<body>

<form action="/simpan-antrian" method="POST">
    @csrf

    <h2>Ambil Antrian Apotik</h2>

    <input type="text" name="nama" placeholder="Nama Pasien" required>

    <textarea name="keluhan" placeholder="Keluhan"></textarea>

    <button type="submit">Ambil Nomor</button>
</form>

</body>
</html>