<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pengaduan</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f2f2f2;
        }

        .header {
            background: red;
            height: 120px;
            text-align: center;
            color: black;
            padding-top: 20px;
        }

        .header img {
            width: 50px;
        }

        .login-box {
            width: 350px;
            margin: 40px auto;
            background: #ccc;
            padding: 25px;
            border-radius: 20px;
            position: relative;
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 20px;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            background: red;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            cursor: pointer;
        }

        input {
            width: 90%;
            padding: 8px;
            margin: 10px 0;
            border-radius: 20px;
            border: 1px solid #999;
        }

        button {
            width: 95%;
            padding: 8px;
            background: #ff5c5c;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #e04b4b;
        }

        .link {
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
    <p>KM Pengaduan</p>
</div>

<div class="login-box">
    <div class="close">x</div>
    <h2>Masuk</h2>

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/login">
    @csrf

    <input type="email" name="email" placeholder="Email">

    <input type="password" name="password" placeholder="Password">

    <button type="submit">Masuk</button>
</form>

    <p class="link">belum punya akun? <a href="{{ url('/register') }}">Registrasi disini</a></p>
</div>

</body>
</html>