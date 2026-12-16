<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMPRI CERTIFICATE</title>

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

        header {
            background: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px #0000000a;
        }

        .logo {
            color: #155eef;
            font-size: 21px;
            font-weight: 800;
        }

        nav a {
            text-decoration: none;
            color: #475467;
            margin-left: 25px;
            font-size: 14px;
            font-weight: 600;
        }

        .hero {
            padding: 100px 8%;
            min-height: 540px;
            display: flex;
            align-items: center;
            background: linear-gradient(120deg, #eaf2ff, #ffffff);
        }

        .hero-content {
            max-width: 650px;
        }

        .tag {
            color: #155eef;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 22px;
        }

        h1 span {
            color: #155eef;
        }

        .description {
            color: #667085;
            line-height: 1.8;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .button {
            display: inline-block;
            background: #155eef;
            color: white;
            padding: 14px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .features {
            padding: 65px 8%;
            text-align: center;
        }

        .features h2 {
            margin-bottom: 35px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 20px #00000008;
        }

        .card h3 {
            margin: 15px 0 10px;
        }

        .card p {
            color: #667085;
            font-size: 14px;
            line-height: 1.7;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #102a56;
            color: white;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            h1 {
                font-size: 34px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            nav a {
                margin-left: 8px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">UMPRI CERTIFICATE</div>

        <nav>
            <a href="/">Beranda</a>
            <a href="#fitur">Fitur</a>
            <a href="#tentang">Tentang</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <div class="tag">DIGITAL CERTIFICATE MANAGEMENT</div>

            <h1>
                Kelola Sertifikat
                <span>Lebih Mudah</span>
                dan Terpercaya
            </h1>

            <p class="description">
                UMPRI CERTIFICATE merupakan sistem digital
                untuk mengelola penerbitan dan verifikasi
                sertifikat kegiatan secara praktis, modern,
                dan aman.
            </p>

            <a href="#fitur" class="button">
                Pelajari Fitur
            </a>
        </div>
    </section>

    <section class="features" id="fitur">
        <h2>Fitur Utama Sistem</h2>

        <div class="cards">
            <div class="card">
                <h3>Data Peserta</h3>
                <p>Mengelola informasi peserta kegiatan.</p>
            </div>

            <div class="card">
                <h3>Penerbitan Sertifikat</h3>
                <p>Menerbitkan sertifikat secara digital.</p>
            </div>

            <div class="card">
                <h3>Verifikasi QR Code</h3>
                <p>Memeriksa keaslian sertifikat secara online.</p>
            </div>
        </div>
    </section>

    <footer id="tentang">
        © 2026 UMPRI CERTIFICATE. All Rights Reserved.
    </footer>

</body>
</html>
