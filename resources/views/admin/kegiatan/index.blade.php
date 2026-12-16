<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kegiatan - UMPRI CERTIFICATE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fc;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            color: #123b70;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            background: #155eef;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #1047b8;
        }

        .btn-edit {
            background: #e0ecff;
            color: #155eef;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .search-box {
            background: white;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f1f5f9;
            color: #334155;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            display: inline;
        }

        @media (max-width: 650px) {
            body {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Data Kegiatan</h1>
            <p class="subtitle">
                Kelola kegiatan dan acara penerbitan sertifikat UMPRI.
            </p>
        </div>

        <a href="{{ route('kegiatan.create') }}" class="btn">
            + Tambah Kegiatan
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('kegiatan.index') }}" method="GET"
          class="search-box">

        <input
            type="text"
            name="search"
            placeholder="Cari nama, jenis, atau lokasi kegiatan..."
            value="{{ $search ?? '' }}"
        >

        <button type="submit" class="btn">Cari</button>

        <a href="{{ route('kegiatan.index') }}"
           class="btn btn-edit">
            Reset
        </a>
    </form>

    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kegiatan</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kegiatans as $index => $kegiatan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $kegiatan->nama_kegiatan }}</td>
                        <td>{{ $kegiatan->jenis_kegiatan }}</td>
                        <td>{{ $kegiatan->lokasi }}</td>
                        <td>{{ $kegiatan->tanggal_mulai }}</td>
                        <td>{{ $kegiatan->tanggal_selesai }}</td>
                        <td>{{ $kegiatan->status }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('kegiatan.edit', $kegiatan) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('kegiatan.destroy', $kegiatan) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">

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
                        <td colspan="8" class="empty">
                            @if($search)
                                Data kegiatan "{{ $search }}" tidak ditemukan.
                            @else
                                Belum ada data kegiatan.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <br>

    <a href="{{ url('/admin/dashboard') }}"
       class="btn btn-edit">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>
