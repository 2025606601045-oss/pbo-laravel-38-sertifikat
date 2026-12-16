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
            margin: 0;
            padding: 35px;
            background: #f3f6fc;
            color: #1e293b;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        h1 {
            color: #123b75;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 17px 0 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: white;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary {
            background: #155eef;
            color: white;
            margin-top: 25px;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
            margin-top: 25px;
            margin-left: 8px;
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

    <h1>Terbitkan Sertifikat</h1>
    <p class="subtitle">
        Lengkapi informasi untuk menerbitkan sertifikat peserta.
    </p>

    <form action="{{ route('sertifikat.store') }}" method="POST">
        @csrf

        <label>Nama Peserta</label>
        <select name="peserta_id" required>
            <option value="">-- Pilih Peserta --</option>

            @foreach($pesertas as $peserta)
                <option value="{{ $peserta->id }}"
                    {{ old('peserta_id') == $peserta->id ? 'selected' : '' }}>
                    {{ $peserta->nama }} - {{ $peserta->npm }}
                </option>
            @endforeach
        </select>
        @error('peserta_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nama Kegiatan</label>
        <select name="kegiatan_id" required>
            <option value="">-- Pilih Kegiatan --</option>

            @foreach($kegiatans as $kegiatan)
                <option value="{{ $kegiatan->id }}"
                    {{ old('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}>
                    {{ $kegiatan->nama_kegiatan }}
                </option>
            @endforeach
        </select>
        @error('kegiatan_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Jenis Sertifikat</label>
        <select name="jenis_sertifikat" required>
            <option value="">-- Pilih Jenis Sertifikat --</option>
            <option value="Sertifikat Peserta"
                {{ old('jenis_sertifikat') == 'Sertifikat Peserta' ? 'selected' : '' }}>
                Sertifikat Peserta
            </option>
            <option value="Sertifikat Kompetensi"
                {{ old('jenis_sertifikat') == 'Sertifikat Kompetensi' ? 'selected' : '' }}>
                Sertifikat Kompetensi
            </option>
        </select>
        @error('jenis_sertifikat')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Tanggal Terbit</label>
        <input type="date"
               name="tanggal_terbit"
               value="{{ old('tanggal_terbit', date('Y-m-d')) }}"
               required>
        @error('tanggal_terbit')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Status Sertifikat</label>
        <select name="status" required>
            <option value="Aktif"
                {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="Tidak Aktif"
                {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>
        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary">
            Terbitkan Sertifikat
        </button>

        <a href="{{ route('sertifikat.index') }}" class="btn btn-back">
            Kembali
        </a>
    </form>

</div>
</body>
</html>
