<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna - UMPRI CERTIFICATE</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fb;
            color: #263445;
        }

        .header {
            background: #123b70;
            color: white;
            padding: 22px 35px;
        }

        .header h2 {
            margin-bottom: 6px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #1769aa;
            color: white;
        }

        .btn-edit {
            background: #e6a23c;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-back {
            background: #64748b;
            color: white;
        }

        .search {
            display: flex;
            gap: 8px;
        }

        .search input {
            padding: 11px;
            border: 1px solid #ccd5e0;
            border-radius: 7px;
            min-width: 230px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #e8edf3;
            text-align: left;
        }

        th {
            background: #edf3fa;
            color: #123b70;
        }

        .role {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #e2edff;
            color: #174d89;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 7px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 7px;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        @media (max-width: 600px) {
            .header {
                padding: 20px;
            }

            .topbar {
                align-items: stretch;
            }

            .search {
                flex-direction: column;
            }

            .search input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>UMPRI CERTIFICATE</h2>
    <p>Manajemen Data Pengguna</p>
</header>

<div class="container">

    <div class="topbar">
        <div>
            <h2>Data Pengguna</h2>
            <p>Kelola akun Admin dan Peserta.</p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Tambah Pengguna
        </a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">

        <form action="{{ route('users.index') }}" method="GET"
              class="search" style="margin-bottom:20px;">

            <input
                type="text"
                name="search"
                placeholder="Cari nama, email, atau role..."
                value="{{ $search }}"
            >

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-back">
                Reset
            </a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="role">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a
                                    href="{{ route('users.edit', $user->id) }}"
                                    class="btn btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('users.destroy', $user->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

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
                        <td colspan="5" style="text-align:center;">
                            Data pengguna belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-back">
            Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>
