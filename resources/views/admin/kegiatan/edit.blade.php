<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan - UMPRI CERTIFICATE</title>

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
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        h1 {
            color: #123b70;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #155eef;
            color: white;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Kegiatan</h1>

    <p class="subtitle">
        Perbarui informasi kegiatan UMPRI CERTIFICATE.
    </p>

    <form action="{{ route('kegiatan.update', $kegiatan) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kegiatan</label>
            <input
                type="text"
                name="nama_kegiatan"
                value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}"
                required
            >
            @error('nama_kegiatan')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Jenis Kegiatan</label>
            <select name="jenis_kegiatan" required>
                @foreach(['Seminar', 'Workshop', 'Pelatihan', 'Kompetisi', 'Webinar', 'Lainnya'] as $jenis)
                    <option value="{{ $jenis }}"
                        {{ old('jenis_kegiatan', $kegiatan->jenis_kegiatan) == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach
            </select>
            @error('jenis_kegiatan')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Lokasi Kegiatan</label>
            <input
                type="text"
                name="lokasi"
                value="{{ old('lokasi', $kegiatan->lokasi) }}"
                required
            >
            @error('lokasi')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input
                type="date"
                name="tanggal_mulai"
                value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai) }}"
                required
            >
            @error('tanggal_mulai')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Selesai</label>
            <input
                type="date"
                name="tanggal_selesai"
                value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai) }}"
                required
            >
            @error('tanggal_selesai')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Deskripsi Kegiatan</label>
            <textarea name="deskripsi">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Status Kegiatan</label>
            <select name="status" required>
                @foreach(['Aktif', 'Selesai', 'Ditunda'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $kegiatan->status) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="buttons">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('kegiatan.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>
