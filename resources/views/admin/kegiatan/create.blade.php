<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kegiatan - UMPRI CERTIFICATE</title>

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

    <h1>Tambah Kegiatan</h1>

    <p class="subtitle">
        Masukkan informasi kegiatan yang akan diterbitkan sertifikatnya.
    </p>

    <form action="{{ route('kegiatan.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Nama Kegiatan</label>
            <input
                type="text"
                name="nama_kegiatan"
                value="{{ old('nama_kegiatan') }}"
                placeholder="Contoh: Seminar Nasional Teknologi"
                required
            >
            @error('nama_kegiatan')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Jenis Kegiatan</label>
            <select name="jenis_kegiatan" required>
                <option value="">-- Pilih Jenis Kegiatan --</option>
                <option value="Seminar" {{ old('jenis_kegiatan') == 'Seminar' ? 'selected' : '' }}>Seminar</option>
                <option value="Workshop" {{ old('jenis_kegiatan') == 'Workshop' ? 'selected' : '' }}>Workshop</option>
                <option value="Pelatihan" {{ old('jenis_kegiatan') == 'Pelatihan' ? 'selected' : '' }}>Pelatihan</option>
                <option value="Kompetisi" {{ old('jenis_kegiatan') == 'Kompetisi' ? 'selected' : '' }}>Kompetisi</option>
                <option value="Webinar" {{ old('jenis_kegiatan') == 'Webinar' ? 'selected' : '' }}>Webinar</option>
                <option value="Lainnya" {{ old('jenis_kegiatan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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
                value="{{ old('lokasi') }}"
                placeholder="Contoh: Aula Universitas Muhammadiyah Pringsewu"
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
                value="{{ old('tanggal_mulai') }}"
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
                value="{{ old('tanggal_selesai') }}"
                required
            >
            @error('tanggal_selesai')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Deskripsi Kegiatan</label>
            <textarea
                name="deskripsi"
                placeholder="Tuliskan deskripsi kegiatan..."
            >{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Status Kegiatan</label>
            <select name="status" required>
                <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Ditunda" {{ old('status') == 'Ditunda' ? 'selected' : '' }}>Ditunda</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="buttons">
            <button type="submit" class="btn btn-primary">
                Simpan Kegiatan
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
