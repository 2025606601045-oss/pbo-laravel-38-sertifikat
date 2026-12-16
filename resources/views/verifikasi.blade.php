<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Sertifikat - UMPRI CERTIFICATE</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 600px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #123b70;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
        }

        .status {
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .valid {
            background: #dcfce7;
            color: #166534;
        }

        .invalid {
            background: #fee2e2;
            color: #991b1b;
        }

        .detail {
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 12px;
        }

        .detail span {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail strong {
            color: #1e293b;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            font-size: 12px;
        }

        @media(max-width: 480px) {
            .container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>UMPRI CERTIFICATE</h1>
        <p>Halaman Verifikasi Keaslian Sertifikat</p>
    </div>

    @if(!$sertifikat)

        <div class="status invalid">
            SERTIFIKAT TIDAK DITEMUKAN
        </div>

        <p style="text-align:center;color:#64748b;">
            Nomor sertifikat tidak terdaftar dalam sistem
            UMPRI CERTIFICATE.
        </p>

    @else

        @if($isValid)

            <div class="status valid">
                SERTIFIKAT VALID
            </div>

        @else

            <div class="status invalid">
                SERTIFIKAT TIDAK AKTIF
            </div>

        @endif

        <div class="detail">
            <span>Nomor Sertifikat</span>
            <strong>{{ $sertifikat->nomor_sertifikat }}</strong>
        </div>

        <div class="detail">
            <span>Nama Peserta</span>
            <strong>{{ $sertifikat->peserta->nama ?? '-' }}</strong>
        </div>

        <div class="detail">
            <span>NPM</span>
            <strong>{{ $sertifikat->peserta->npm ?? '-' }}</strong>
        </div>

        <div class="detail">
            <span>Program Studi</span>
            <strong>{{ $sertifikat->peserta->program_studi ?? '-' }}</strong>
        </div>

        <div class="detail">
            <span>Nama Kegiatan</span>
            <strong>{{ $sertifikat->kegiatan->nama_kegiatan ?? '-' }}</strong>
        </div>

        <div class="detail">
            <span>Jenis Sertifikat</span>
            <strong>{{ $sertifikat->jenis_sertifikat }}</strong>
        </div>

        <div class="detail">
            <span>Tanggal Terbit</span>
            <strong>
                {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d-m-Y') }}
            </strong>
        </div>

    @endif

    <div class="footer">
        &copy; {{ date('Y') }} UMPRI CERTIFICATE
        <br>
        Sistem Penerbitan dan Verifikasi Sertifikat
    </div>

</div>

</body>
</html>
