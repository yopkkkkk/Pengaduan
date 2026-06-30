<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Pengaduan</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f2f2f2;
        }

        .header {
            background: #d50000;
            height: 120px;
            text-align: center;
            color: black;
            padding-top: 20px;
        }

        .header img {
            width: 55px;
        }

        .header p {
            margin-top: 5px;
            font-weight: bold;
        }

        .register-box {
            width: 350px;
            margin: 40px auto;
            background: #d3d3d3;
            padding: 30px;
            border-radius: 25px;
            position: relative;
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 35px;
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

        label {
            font-size: 14px;
        }

        input {
            width: 95%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 20px;
            border: 1px solid #777;
            background: #eaeaea;
        }

        .password-box {
            position: relative;
        }

        .password-box span {
            position: absolute;
            right: 15px;
            top: 12px;
            cursor: pointer;
        }

        button {
            width: 60%;
            margin: auto;
            display: block;
            padding: 8px;
            border: 2px solid black;
            background: #ff6666;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #ff4d4d;
        }

        .alert-success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }

        .alert-error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
    <p>Km Pengaduan</p>
</div>

<div class="register-box">

    <a href="{{ url('/login') }}" class="close">×</a>

    <h2>Registrasi</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf

        <label>Username</label>
        <input type="text" name="name">

        <label>Email</label>
        <input type="email" name="email">

        <label>Password</label>
        <div class="password-box">
            <input type="password" name="password">
            <span>👁</span>
        </div>

        <label>Konfirmasi password</label>
        <div class="password-box">
            <input type="password" name="konfirmasi_password">
            <span>👁</span>
        </div>

        <br>

        <button type="submit">Masuk</button>
    </form>

</div>

</body>
</html>