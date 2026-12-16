<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sertifikat - UMPRI CERTIFICATE</title>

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
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            color: #123b70;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            min-width: 250px;
        }

        button, .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            color: white;
            background: #155eef;
        }

        .btn-add {
            background: #123b70;
        }

        .btn-edit {
            background: #e0ecff;
            color: #155eef;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-dashboard {
            display: inline-block;
            margin-bottom: 20px;
            color: #155eef;
            text-decoration: none;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #123b70;
            color: white;
        }

        .status {
            background: #dcfce7;
            color: #166534;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .qr-code {
            width: 100px;
            height: 100px;
            object-fit: contain;
            border: 1px solid #e2e8f0;
            padding: 5px;
            border-radius: 6px;
            background: white;
            display: block;
        }

        .qr-error {
            color: #dc2626;
            font-size: 12px;
        }

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        @media(max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 15px;
            }

            input {
                min-width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ url('/admin/dashboard') }}" class="btn-dashboard">
        ← Kembali ke Dashboard
    </a>

    <h2>Data Sertifikat</h2>
    <p class="subtitle">
        Kelola penerbitan dan data sertifikat peserta UMPRI.
    </p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="top-bar">
        <form action="{{ route('sertifikat.index') }}" method="GET">
            <input type="text"
                name="search"
                placeholder="Cari nomor, peserta, atau kegiatan..."
                value="{{ $search }}">

            <button type="submit">Cari</button>
        </form>

        <a href="{{ route('sertifikat.create') }}" class="btn btn-add">
            + Terbitkan Sertifikat
        </a>
    </div>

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
                    <th>QR Code</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sertifikats as $sertifikat)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $sertifikat->nomor_sertifikat }}</td>

                        <td>{{ $sertifikat->peserta->nama }}</td>

                        <td>{{ $sertifikat->kegiatan->nama_kegiatan }}</td>

                        <td>{{ $sertifikat->jenis_sertifikat }}</td>

                        <td>{{ $sertifikat->tanggal_terbit }}</td>

                        <td>
                            @if ($sertifikat->qr_code)
                                <img
                                    src="{{ asset('storage/' . $sertifikat->qr_code) }}"
                                    alt="QR Code Sertifikat"
                                    width="100"
                                    height="100"
                                    class="qr-code"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                                <span class="qr-error" style="display:none;">
                                    QR Code gagal dimuat
                                </span>
                            @else
                                <span class="qr-error">
                                    Belum tersedia
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="status">
                                {{ $sertifikat->status }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('sertifikat.edit', $sertifikat) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('sertifikat.destroy', $sertifikat) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus sertifikat ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:25px;">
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

