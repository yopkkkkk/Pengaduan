<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Pengaduan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: url('https://img.freepik.com/free-vector/customer-support-flat-illustration_23-2148892786.jpg');
            background-size: cover;
            background-position: center;
        }

        .navbar {
            background: #d50000;
            height: 140px;
            position: relative;
            color: black;
        }

        .logo {
            position: absolute;
            left: 15px;
            top: 20px;
            text-align: center;
        }

        .logo img {
            width: 70px;
        }

        .logo p {
            font-weight: bold;
        }

        .judul {
            text-align: center;
            padding-top: 55px;
            font-size: 22px;
            font-weight: bold;
        }

        .profile {
            position: absolute;
            right: 15px;
            top: 20px;
        }

        .profile img {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: white;
        }

        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-box {
            width: 500px;
            background: #e6e6e6;
            border: 1px solid #777;
            padding: 30px;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: #ff4d4d;
            text-align: center;
            line-height: 25px;
            color: white;
            font-weight: bold;
            border: 2px solid black;
            cursor: pointer;
        }


        .form-box h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #777;
        }

        textarea {
            height: 80px;
            resize: none;
        }

        .upload {
            margin-bottom: 20px;
        }

        .upload label {
            border: 1px solid red;
            color: red;
            padding: 5px 10px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
        }

        .upload input {
            display: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #ff6666;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }

        footer {
            background: black;
            color: white;
            text-align: center;
            padding: 30px;
            font-size: 20px;
            font-weight: bold;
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
            Layanan pengaduan
        </div>

        <div class="profile">
            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png">
        </div>

    </div>

    <div class="container">

        <div class="form-box">

        <a href="{{ url('/dashboard') }}" class="close">×</a>

            <h2>Sampaikan laporan mu</h2>
            @if(session('success'))
                <div style="
                                background: lightgreen;
                                padding:10px;
                                margin-bottom:15px;
                                border-radius:5px;
                            ">
                    {{ session('success') }}
                </div>
            @endif
            <form action="/form-masyarakat" method="POST">
                @csrf

                <input type="text" name="judul" placeholder="Judul laporan">

                <textarea name="isi" placeholder="Isi laporan"></textarea>

                <input type="date" name="tanggal">

                <input type="text" name="tempat" placeholder="Tempat Kejadian">

                <input type="text" name="instansi" placeholder="Instansi Tujuan">

                <input type="text" name="kategori" placeholder="Kategori Laporan">

                <button type="submit">Lapor</button>
            </form>

        </div>

    </div>

    <footer>
        Dibuat oleh
    </footer>

</body>

</html>