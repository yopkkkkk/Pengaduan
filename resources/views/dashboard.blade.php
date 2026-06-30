<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Pengaduan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            background: #f5f5f5;
        }

        .navbar {
            background: #d50000;
            height: 120px;
            position: relative;
            color: black;
        }

        .logo {
            position: absolute;
            left: 20px;
            top: 15px;
            text-align: center;
        }

        .logo img {
            width: 60px;
        }

        .logo p {
            font-size: 14px;
            font-weight: bold;
        }

        .login-btn {
            position: absolute;
            right: 20px;
            top: 20px;
        }

        .login-btn a {
            text-decoration: none;
            background: #e0e0e0;
            padding: 10px 18px;
            border-radius: 20px;
            color: black;
            font-weight: bold;
        }

        .judul {
            text-align: center;
            padding-top: 60px;
        }

        .judul h1 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .judul h2 {
            font-size: 18px;
        }

        .lapor-btn {
            display: inline-block;
            text-decoration: none;
            background: #d50000;
            color: white;
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            transition: 0.3s;
        }

        .lapor-btn:hover {
            background: #a80000;
        }

        .content {
            text-align: center;
            margin-top: 10px;
            background-size: cover;
        }

        .content img {
            width: 100%;
            max-width: 740px;
            height: auto;
        }

        footer {
            background: black;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 90px;
            font-size: 30px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="navbar">

        <div class="logo">
            <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
            <p>KP Pengaduan</p>
        </div>

        <div class="login-btn">
            <a href="{{ url('/login') }}">Logout</a>
        </div>

        <div class="judul">
            <h1>Selamat datang</h1>
            <h2>Layanan pengaduan</h2>
        </div>

    </div>

    <div class="content">
        <img src="https://img.freepik.com/free-vector/customer-support-flat-illustration_23-2148892786.jpg">

        <br><br>

        <a href="{{ url('/form-masyarakat') }}" class="lapor-btn">
            Buat Laporan
        </a>
          <a href="/dashboard-masyarakat">
                    <button type="button" class="lapor-btn">
                        Lihat Status Laporan
                    </button>
                </a>
    </div>

    <footer>
        Dibuat oleh
    </footer>

</body>

</html>