<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - UMPRI CERTIFICATE</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fc;
            color: #172b4d;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #102a56;
            color: white;
            padding: 30px 20px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 45px;
            color: #ffffff;
        }

        .sidebar p {
            color: #a9bddc;
            font-size: 11px;
            margin: 25px 0 12px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            color: #dce7f8;
            text-decoration: none;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #155eef;
            color: white;
        }

        .main {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 14px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 25px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #667085;
            font-size: 14px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 4px 18px #00000008;
        }

        .card p {
            color: #667085;
            font-size: 13px;
            margin-bottom: 17px;
        }

        .card h2 {
            color: #155eef;
            font-size: 29px;
        }

        .content {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 13px;
        }

        .content h3 {
            margin-bottom: 12px;
        }

        .content p {
            color: #667085;
            font-size: 14px;
            line-height: 1.7;
        }

        .logout-form {
            margin-top: 30px;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-button:hover {
            background: #b91c1c;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .main {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">UMPRI CERTIFICATE</div>

        <p>Menu Utama</p>

        <a href="{{ route('admin.dashboard') }}" class="active">
            Dashboard
        </a>

        <p>Manajemen Data</p>

        <a href="{{ route('peserta.index') }}">
            Data Peserta
        </a>

        <a href="{{ route('kegiatan.index') }}">
            Data Kegiatan
        </a>

        <a href="{{ route('sertifikat.index') }}">
            Data Sertifikat
        </a>

        <!-- MENU BARU DATA PENGGUNA -->
        <a href="{{ route('users.index') }}">
            Data Pengguna
        </a>

        <p>Verifikasi dan Laporan</p>

        <a href="{{ route('sertifikat.index') }}">
            QR Code Sertifikat
        </a>

        <a href="{{ route('laporan.index') }}">
            Laporan Sertifikat
        </a>

        <form action="{{ route('logout') }}"
              method="POST"
              class="logout-form">
            @csrf

            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="topbar">
            <h2>Dashboard</h2>

            <div class="admin">
                Administrator: {{ Auth::user()->name }}
            </div>
        </div>

        <!-- SAMBUTAN -->
        <div class="welcome">
            <h1>Selamat Datang, Admin!</h1>

            <p>
                Ringkasan pengelolaan sertifikat UMPRI.
                Kelola peserta, kegiatan, penerbitan sertifikat,
                dan verifikasi secara digital.
            </p>
        </div>

        <!-- STATISTIK OTOMATIS DARI DATABASE -->
        <div class="cards">

            <div class="card">
                <p>Total Peserta</p>
                <h2>{{ $totalPeserta }}</h2>
            </div>

            <div class="card">
                <p>Total Kegiatan</p>
                <h2>{{ $totalKegiatan }}</h2>
            </div>

            <div class="card">
                <p>Total Sertifikat</p>
                <h2>{{ $totalSertifikat }}</h2>
            </div>

            <div class="card">
                <p>Sertifikat Aktif</p>
                <h2>{{ $sertifikatAktif }}</h2>
            </div>

        </div>

        <!-- INFORMASI SISTEM -->
        <div class="content">
            <h3>Informasi Sistem</h3>

            <p>
                UMPRI CERTIFICATE merupakan sistem untuk
                mengelola penerbitan dan verifikasi sertifikat
                kegiatan secara digital. Sistem ini membantu
                Admin mengelola data peserta, kegiatan,
                penerbitan sertifikat, QR Code, dan laporan.
            </p>
        </div>

    </main>

</div>

</body>
</html>
