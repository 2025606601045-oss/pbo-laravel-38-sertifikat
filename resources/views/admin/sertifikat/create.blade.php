<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terbitkan Sertifikat - UMPRI CERTIFICATE</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        h2 {
            color: #123b70;
            margin-bottom: 8px;
        }

        p {
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 16px 0 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            background: #123b70;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 22px;
        }

        button:hover {
            background: #155eef;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #155eef;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('sertifikat.index') }}" class="back">
        ← Kembali ke Data Sertifikat
    </a>

    <h2>Terbitkan Sertifikat</h2>

    <p>
        Lengkapi informasi untuk menerbitkan sertifikat peserta.
    </p>

    <form action="{{ route('sertifikat.store') }}" method="POST">
        @csrf

        <!-- Pilihan Peserta -->
        <label>Nama Peserta</label>

        <select name="peserta_id" required>
            <option value="">-- Pilih Peserta --</option>

            @foreach($pesertas as $peserta)
                <option
                    value="{{ $peserta->id }}"
                    {{ old('peserta_id') == $peserta->id ? 'selected' : '' }}
                >
                    {{ $peserta->nama }} - {{ $peserta->npm }}
                </option>
            @endforeach
        </select>

        @error('peserta_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Pilihan Kegiatan -->
        <label>Nama Kegiatan</label>

        <select name="kegiatan_id" required>
            <option value="">-- Pilih Kegiatan --</option>

            @foreach($kegiatans as $kegiatan)
                <option
                    value="{{ $kegiatan->id }}"
                    {{ old('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}
                >
                    {{ $kegiatan->nama_kegiatan }}
                </option>
            @endforeach
        </select>

        @error('kegiatan_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Pilihan Jenis Sertifikat -->
        <label>Jenis Sertifikat</label>

        <select name="jenis_sertifikat" required>
            <option value="">-- Pilih Jenis Sertifikat --</option>

            <option
                value="Sertifikat Partisipasi"
                {{ old('jenis_sertifikat') == 'Sertifikat Partisipasi' ? 'selected' : '' }}
            >
                Sertifikat Partisipasi
            </option>

            <option
                value="Sertifikat Kompetensi"
                {{ old('jenis_sertifikat') == 'Sertifikat Kompetensi' ? 'selected' : '' }}
            >
                Sertifikat Kompetensi
            </option>
        </select>

        @error('jenis_sertifikat')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Tanggal Terbit -->
        <label>Tanggal Terbit</label>

        <input
            type="date"
            name="tanggal_terbit"
            value="{{ old('tanggal_terbit', date('Y-m-d')) }}"
            required
        >

        @error('tanggal_terbit')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- Status Sertifikat -->
        <label>Status Sertifikat</label>

        <select name="status" required>
            <option
                value="Aktif"
                {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}
            >
                Aktif
            </option>

            <option
                value="Tidak Aktif"
                {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}
            >
                Tidak Aktif
            </option>
        </select>

        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">
            Terbitkan Sertifikat
        </button>

    </form>

</div>

</body>
</html>
