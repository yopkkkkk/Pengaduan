<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Masyarakat</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            background:#f5f5f5;
        }

        .navbar{
            background:#d50000;
            height:140px;
            position:relative;
            color:black;
        }

        .logo{
            position:absolute;
            left:15px;
            top:20px;
            text-align:center;
        }

        .logo img{
            width:70px;
        }

        .logo p{
            font-weight:bold;
        }

        .judul{
            text-align:center;
            padding-top:55px;
            font-size:22px;
            font-weight:bold;
        }

        .profile{
            position:absolute;
            right:15px;
            top:20px;
        }

        .profile img{
            width:55px;
            height:55px;
            border-radius:50%;
            background:white;
        }

        .container{
            flex:1;
            padding:20px;
        }

        .card{
            background:#e6e6e6;
            border:1px solid #777;
            padding:20px;
            margin-bottom:20px;
            border-radius:10px;
        }

        .card h2{
            margin-bottom:10px;
        }

        .card p{
            margin-bottom:8px;
        }

        .status{
            display:inline-block;
            padding:8px 15px;
            border-radius:20px;
            color:white;
            font-weight:bold;
            margin-top:10px;
        }

        .proses{
            background:orange;
        }

        .diverifikasi{
            background:blue;
        }

        .selesai{
            background:green;
        }

        .btn{
            display:inline-block;
            margin-bottom:20px;
            background:#d50000;
            color:white;
            padding:10px 20px;
            border-radius:20px;
            text-decoration:none;
            font-weight:bold;
        }

        footer{
            background:black;
            color:white;
            text-align:center;
            padding:30px;
            font-size:20px;
            font-weight:bold;
        }
    </style>
</head>

<body>

    <div class="navbar">

        <div class="logo">
            <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
            <p>Km Pengaduan</p>
        </div>

        <div class="judul">
            Dashboard Masyarakat
        </div>

        <div class="profile">
            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png">
        </div>

    </div>

    <div class="container">

        <a href="/form-masyarakat" class="btn">
            + Buat Laporan
        </a>

        @foreach($pengaduans as $pengaduan)

        <div class="card">

            <h2>{{ $pengaduan->judul }}</h2>

            <p>
                <b>Isi Laporan:</b><br>
                {{ $pengaduan->isi }}
            </p>

            <p>
                <b>Tanggal:</b>
                {{ $pengaduan->tanggal }}
            </p>

            <p>
                <b>Tempat:</b>
                {{ $pengaduan->tempat }}
            </p>

            <p>
                <b>Instansi:</b>
                {{ $pengaduan->instansi }}
            </p>

            <p>
                <b>Kategori:</b>
                {{ $pengaduan->kategori }}
            </p>

            <div class="status {{ $pengaduan->status }}">
                {{ $pengaduan->status }}
            </div>

        </div>

        @endforeach

    </div>

    <footer>
        Dibuat oleh
    </footer>

</body>

</html>