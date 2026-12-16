<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta - UMPRI CERTIFICATE</title>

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
            min-width: 850px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #123b70;
            color: white;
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

    <a href="{{ route('admin.dashboard') }}" class="btn-dashboard">
        ← Kembali ke Dashboard
    </a>

    <h2>Data Peserta</h2>
    <p class="subtitle">
        Kelola data peserta UMPRI CERTIFICATE.
    </p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="top-bar">

        <form action="{{ route('peserta.index') }}" method="GET">
            <input
                type="text"
                name="search"
                placeholder="Cari nama atau NPM peserta..."
                value="{{ $search ?? request('search') }}"
            >

            <button type="submit">Cari</button>
        </form>

        <a href="{{ route('peserta.create') }}" class="btn btn-add">
            + Tambah Peserta
        </a>

    </div>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>NPM</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Program Studi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pesertas as $peserta)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $peserta->nama }}</td>
                        <td>{{ $peserta->npm }}</td>
                        <td>{{ $peserta->email }}</td>
                        <td>{{ $peserta->no_hp ?? '-' }}</td>
                        <td>{{ $peserta->program_studi }}</td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ route('peserta.edit', $peserta) }}"
                                    class="btn btn-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('peserta.destroy', $peserta) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus peserta ini?')"
                                >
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
                        <td colspan="7" style="text-align:center;padding:25px;">
                            Belum ada data peserta.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

</body>
</html>


