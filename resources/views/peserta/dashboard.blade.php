<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - UMPRI CERTIFICATE</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .navbar {
            background: #123b70;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .navbar h2 {
            font-size: 20px;
        }

        .logout {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .welcome h1 {
            color: #123b70;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
            line-height: 1.6;
        }

        .section-title {
            margin-bottom: 18px;
            color: #123b70;
        }

        .certificate-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .certificate-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .certificate-card h3 {
            color: #123b70;
            margin-bottom: 16px;
        }

        .detail {
            margin-bottom: 13px;
        }

        .detail span {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .detail strong {
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: bold;
        }

        .qr {
            text-align: center;
            margin: 18px 0;
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .qr img {
            width: 130px;
            height: 130px;
            object-fit: contain;
        }

        .verify-button {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #1d4ed8;
            color: white;
            padding: 11px;
            border-radius: 7px;
            margin-top: 12px;
        }

        /* Tombol Cetak Sertifikat */
        .print-button {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #15803d;
            color: white;
            padding: 11px;
            border-radius: 7px;
            margin-top: 10px;
        }

        .print-button:hover {
            background: #166534;
        }

        .verify-button:hover {
            background: #1e40af;
        }

        .empty {
            background: white;
            padding: 35px;
            border-radius: 12px;
            text-align: center;
            color: #64748b;
        }

        .footer {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 18px;
            }

            .welcome {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>UMPRI CERTIFICATE</h2>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>

    <div class="container">

        <div class="welcome">
            <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>

            <p>
                Selamat datang di Dashboard Peserta UMPRI CERTIFICATE.
                Berikut adalah daftar sertifikat yang telah diterbitkan
                untuk Anda.
            </p>
        </div>

        <h2 class="section-title">Sertifikat Saya</h2>

        <div class="certificate-list">

            @forelse($sertifikats as $sertifikat)

                <div class="certificate-card">

                    <h3>{{ $sertifikat->jenis_sertifikat }}</h3>

                    <div class="detail">
                        <span>Nomor Sertifikat</span>
                        <strong>{{ $sertifikat->nomor_sertifikat }}</strong>
                    </div>

                    <div class="detail">
                        <span>Nama Kegiatan</span>
                        <strong>{{ $sertifikat->kegiatan->nama_kegiatan }}</strong>
                    </div>

                    <div class="detail">
                        <span>Tanggal Terbit</span>
                        <strong>
                            {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d-m-Y') }}
                        </strong>
                    </div>

                    <div class="detail">
                        <span>Status</span>
                        <span class="status">
                            {{ $sertifikat->status }}
                        </span>
                    </div>

                    <div class="qr">
                        <p style="margin-bottom:10px;">
                            QR Code Sertifikat
                        </p>

                        @if($sertifikat->qr_code)
                            <img
                                src="{{ asset('storage/' . $sertifikat->qr_code) }}"
                                alt="QR Code Sertifikat"
                            >
                        @else
                            <p>QR Code belum tersedia.</p>
                        @endif
                    </div>

                    <!-- Tombol Verifikasi -->
                    <a
                        href="{{ route('sertifikat.verifikasi', $sertifikat->nomor_sertifikat) }}"
                        class="verify-button"
                        target="_blank"
                    >
                        Periksa Keaslian Sertifikat
                    </a>

                    <!-- Tombol Cetak dan Download PDF -->
                    <a
                        href="{{ route('peserta.sertifikat.cetak', $sertifikat->id) }}"
                        class="print-button"
                        target="_blank"
                    >
                        Cetak / Download Sertifikat PDF
                    </a>

                </div>

            @empty

                <div class="empty">
                    <h3>Belum Ada Sertifikat</h3>
                    <p>
                        Saat ini belum ada sertifikat yang diterbitkan
                        untuk akun Anda.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

    <div class="footer">
        &copy; {{ date('Y') }} UMPRI CERTIFICATE
        <br>
        Sistem Penerbitan dan Verifikasi Sertifikat
    </div>

</body>
</html>


