<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f1f1f1;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            background: #d50000;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
        }

        .menu {
            list-style: none;
        }

        .menu li {
            margin-bottom: 20px;
        }

        .menu a {
            text-decoration: none;
            color: white;
            display: block;
            padding: 12px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .menu a:hover {
            background: white;
            color: #d50000;
        }

        /* CONTENT */

        .content {
            flex: 1;
            padding: 30px;
        }

        .navbar {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #d50000;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
        }

        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        table th {
            background: #d50000;
            color: white;
            padding: 15px;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .edit {
            background: orange;
            color: white;
        }

        .hapus {
            background: red;
            color: white;
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <h2>Admin Panel</h2>

        <ul class="menu">
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Data Pengaduan</a></li>
            <li><a href="#">Masyarakat</a></li>
            <li><a href="#">Petugas</a></li>
            <li><a href="#">Laporan</a></li>
            <li><a href="login">Logout</a></li>
        </ul>

    </div>

    <div class="content">

        <div class="navbar">
            <h2>Dashboard Admin Pengaduan</h2>

            <div>
                {{ ucfirst(Auth::user()->role) }}
            </div>
        </div>

        <div class="card-container">

            <div class="card">
                <h3>Total Pengaduan</h3>
                <p>{{ $total }}</p>
            </div>

            <div class="card">
                <h3>Diproses</h3>
                <p>{{ $proses }}</p>
            </div>

            <div class="card">
                <h3>Selesai</h3>
                <p>{{ $selesai }}</p>
            </div>

        </div>

        <table>

            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Judul Laporan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            @foreach($pengaduans as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>Masyarakat</td>

                    <td>{{ $item->judul }}</td>

                    <td>

                        @if($item->status == 'proses')

                            <span style="
                                                background:orange;
                                                color:white;
                                                padding:5px 10px;
                                                border-radius:10px;
                                            ">
                                Proses
                            </span>

                        @elseif($item->status == 'selesai')

                            <span style="
                                                background:green;
                                                color:white;
                                                padding:5px 10px;
                                                border-radius:10px;
                                            ">
                                Selesai
                            </span>

                        @else

                            <span style="
                                                background:blue;
                                                color:white;
                                                padding:5px 10px;
                                                border-radius:10px;
                                            ">
                                Diverifikasi
                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="/selesai/{{ $item->id }}">
                            <button class="btn edit">
                                Selesai
                            </button>
                        </a>

                        <a href="/hapus/{{ $item->id }}">
                            <button class="btn hapus">
                                Hapus
                            </button>
                        </a>

                    </td>

                </tr>

            @endforeach

        </table>

    </div>

</body>

</html>