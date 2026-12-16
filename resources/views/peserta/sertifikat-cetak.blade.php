<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat - UMPRI CERTIFICATE</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Georgia, 'Times New Roman', serif;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #e2e8f0;
            color: #1e293b;
        }

        .toolbar {
            text-align: center;
            margin-bottom: 20px;
            font-family: Arial, sans-serif;
        }

        .toolbar button {
            background: #123b70;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 6px;
            cursor: pointer;
            margin: 5px;
        }

        .certificate {
            width: 100%;
            max-width: 1100px;
            min-height: 750px;
            margin: auto;
            padding: 18px;
            background: white;
            border: 8px double #c49b42;
            box-shadow: 0 5px 20px rgba(0,0,0,.12);
        }

        .inner {
            min-height: 700px;
            border: 2px solid #123b70;
            padding: 45px;
            text-align: center;
            position: relative;
        }

        .brand {
            color: #123b70;
            font-family: Arial, sans-serif;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 4px;
        }

        h1 {
            color: #123b70;
            font-size: 48px;
            margin: 35px 0 12px;
            letter-spacing: 5px;
        }

        .subtitle {
            font-size: 17px;
            color: #64748b;
        }

        .given {
            margin-top: 35px;
            font-size: 18px;
        }

        .name {
            color: #123b70;
            font-size: 38px;
            font-weight: bold;
            margin: 18px 0;
            border-bottom: 2px solid #c49b42;
            display: inline-block;
            padding: 0 35px 10px;
        }

        .description {
            font-size: 17px;
            line-height: 1.8;
            max-width: 750px;
            margin: 20px auto;
        }

        .event {
            font-size: 22px;
            font-weight: bold;
            color: #123b70;
            margin: 15px 0;
        }

        .number {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #64748b;
            margin-top: 20px;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-top: 35px;
            gap: 20px;
        }

        .signature {
            width: 220px;
            text-align: center;
            font-size: 14px;
        }

        .signature-line {
            border-top: 1px solid #334155;
            padding-top: 10px;
            margin-top: 65px;
        }

        .qr img {
            width: 110px;
            height: 110px;
        }

        .qr p {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #64748b;
        }

        @media(max-width: 650px) {
            .certificate {
                min-height: auto;
            }

            .inner {
                padding: 20px;
            }

            h1 {
                font-size: 30px;
            }

            .name {
                font-size: 25px;
                padding: 0 10px 8px;
            }

            .bottom {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        /* PENGATURAN CETAK SATU HALAMAN A4 LANDSCAPE */
        @media print {

            @page {
                size: A4 landscape;
                margin: 0;
            }

            html,
            body {
                width: 297mm;
                height: 210mm;
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
                overflow: hidden;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .toolbar {
                display: none !important;
            }

            .certificate {
                width: 297mm;
                height: 210mm;
                max-width: none;
                min-height: 0;
                margin: 0;
                padding: 7mm;
                border: 6px double #c49b42;
                box-shadow: none;
                overflow: hidden;
                page-break-inside: avoid;
                page-break-after: avoid;
                break-inside: avoid;
                break-after: avoid;
            }

            .inner {
                width: 100%;
                height: 100%;
                min-height: 0;
                padding: 8mm 12mm;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                overflow: hidden;
                text-align: center;
            }

            .brand {
                font-size: 14px;
            }

            h1 {
                font-size: 34px;
                margin: 0;
                letter-spacing: 4px;
            }

            .subtitle {
                font-size: 14px;
                margin: 0;
            }

            .given {
                margin: 0;
                font-size: 14px;
            }

            .name {
                font-size: 29px;
                margin: 0 auto;
                padding: 0 25px 5px;
            }

            .description {
                font-size: 13px;
                line-height: 1.4;
                max-width: 750px;
                margin: 0 auto;
            }

            .event {
                font-size: 18px;
                margin: 0;
            }

            .number {
                font-size: 11px;
                margin-top: 0;
            }

            .bottom {
                margin-top: 0;
                align-items: end;
                flex-wrap: nowrap;
            }

            .signature {
                font-size: 12px;
            }

            .signature-line {
                margin-top: 25px;
            }

            .qr img {
                width: 80px;
                height: 80px;
            }

            .qr p {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

<div class="toolbar">
    <button onclick="window.print()">
        Cetak / Simpan PDF
    </button>

    <button onclick="window.history.back()">
        Kembali
    </button>
</div>

<div class="certificate">

    <div class="inner">

        <div class="brand">
            UMPRI CERTIFICATE
        </div>

        <h1>SERTIFIKAT</h1>

        <p class="subtitle">
            DIBERIKAN KEPADA
        </p>

        <p class="given">
            Dengan bangga diberikan kepada:
        </p>

        <div class="name">
            {{ $sertifikat->peserta->nama }}
        </div>

        <div class="event">
            {{ $sertifikat->kegiatan->nama_kegiatan }}
        </div>

        <!-- DESKRIPSI OTOMATIS DARI STRATEGY PATTERN -->
        <div class="description">
            {{ $deskripsi }}
        </div>

        <div class="number">
            Nomor Sertifikat:
            <strong>
                {{ $sertifikat->nomor_sertifikat }}
            </strong>
        </div>

        <div class="bottom">

            <div class="signature">
                <p>
                    Tanggal Terbit:
                    <br>
                    <strong>
                        {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d F Y') }}
                    </strong>
                </p>

                <div class="signature-line">
                    Panitia Penyelenggara
                </div>
            </div>

            <div class="qr">

                @if($sertifikat->qr_code)
                    <img
                        src="{{ asset('storage/' . $sertifikat->qr_code) }}"
                        alt="QR Code Sertifikat"
                    >
                @endif

                <p>Pindai untuk verifikasi</p>

            </div>

        </div>

    </div>

</div>

</body>
</html>
