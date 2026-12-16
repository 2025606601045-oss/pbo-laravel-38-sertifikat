<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sertifikat - UMPRI CERTIFICATE</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        h2 {
            color: #123b70;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #155eef;
            text-decoration: none;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 20px;
            border-radius: 10px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card strong {
            font-size: 27px;
            color: #123b70;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: end;
            margin-bottom: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        label {
            font-size: 13px;
            color: #475569;
            font-weight: bold;
        }

        input, select {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button, .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            background: #155eef;
        }

        .btn-reset {
            background: #64748b;
        }

        .btn-print {
            background: #15803d;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #123b70;
            color: white;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
        }

        .status-nonaktif {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media(max-width: 700px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                max-width: none;
            }

            .no-print {
                display: none !important;
            }

            table {
                min-width: 0;
            }

            th, td {
                font-size: 10px;
                padding: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back no-print">
        ← Kembali ke Dashboard
    </a>

    <h2>Laporan Sertifikat</h2>

    <p class="subtitle">
        Rekap penerbitan sertifikat UMPRI CERTIFICATE.
    </p>

    <!-- Statistik -->
    <div class="stats">

        <div class="stat-card">
            <h3>Total Sertifikat</h3>
            <strong>{{ $totalSertifikat }}</strong>
        </div>

        <div class="stat-card">
            <h3>Sertifikat Aktif</h3>
            <strong>{{ $sertifikatAktif }}</strong>
        </div>

        <div class="stat-card">
            <h3>Sertifikat Tidak Aktif</h3>
            <strong>{{ $sertifikatTidakAktif }}</strong>
        </div>

    </div>

    <!-- Form Filter -->
    <form action="{{ route('laporan.index') }}"
          method="GET"
          class="filters no-print">

        <div class="form-group">
            <label>Cari Sertifikat</label>
            <input
                type="text"
                name="search"
                placeholder="Nomor, peserta, kegiatan"
                value="{{ request('search') }}"
            >
        </div>

        <div class="form-group">
            <label>Tanggal Dari</label>
            <input
                type="date"
                name="tanggal_dari"
                value="{{ request('tanggal_dari') }}"
            >
        </div>

        <div class="form-group">
            <label>Tanggal Sampai</label>
            <input
                type="date"
                name="tanggal_sampai"
                value="{{ request('tanggal_sampai') }}"
            >
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="Aktif"
                    {{ request('status') == 'Aktif' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="Tidak Aktif"
                    {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>
        </div>

        <button type="submit">Filter</button>

        <a href="{{ route('laporan.index') }}"
           class="btn btn-reset">
            Reset
        </a>

    </form>

    <!-- Tombol Cetak -->
    <button onclick="window.print()" class="btn btn-print no-print">
        Cetak Laporan
    </button>

    <!-- Tabel Laporan -->
    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Sertifikat</th>
                    <th>Nama Peserta</th>
                    <th>Kegiatan</th>
                    <th>Jenis Sertifikat</th>
                    <th>Tanggal Terbit</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($sertifikats as $sertifikat)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $sertifikat->nomor_sertifikat }}
                        </td>

                        <td>
                            {{ $sertifikat->peserta->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $sertifikat->kegiatan->nama_kegiatan ?? '-' }}
                        </td>

                        <td>
                            {{ $sertifikat->jenis_sertifikat }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d-m-Y') }}
                        </td>

                        <td>
                            @if($sertifikat->status == 'Aktif')
                                <span class="status">Aktif</span>
                            @else
                                <span class="status status-nonaktif">
                                    {{ $sertifikat->status }}
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada data sertifikat.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
