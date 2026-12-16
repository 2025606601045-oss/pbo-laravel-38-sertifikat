<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sertifikat - UMPRI CERTIFICATE</title>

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
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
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
            background: white;
        }

        button, .back {
            display: inline-block;
            background: #123b70;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 22px;
            text-decoration: none;
            font-size: 14px;
        }

        .back {
            background: #64748b;
            margin-left: 8px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Sertifikat</h2>
    <p>Perbarui informasi sertifikat UMPRI CERTIFICATE.</p>

    @if ($errors->any())
        <div class="alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sertifikat.update', $sertifikat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Peserta</label>
        <select name="peserta_id" required>
            <option value="">Pilih Peserta</option>
            @foreach ($pesertas as $peserta)
                <option value="{{ $peserta->id }}"
                    {{ old('peserta_id', $sertifikat->peserta_id) == $peserta->id ? 'selected' : '' }}>
                    {{ $peserta->nama }} - {{ $peserta->npm }}
                </option>
            @endforeach
        </select>

        <label>Kegiatan</label>
        <select name="kegiatan_id" required>
            <option value="">Pilih Kegiatan</option>
            @foreach ($kegiatans as $kegiatan)
                <option value="{{ $kegiatan->id }}"
                    {{ old('kegiatan_id', $sertifikat->kegiatan_id) == $kegiatan->id ? 'selected' : '' }}>
                    {{ $kegiatan->nama_kegiatan }}
                </option>
            @endforeach
        </select>

        <label>Jenis Sertifikat</label>
        <select name="jenis_sertifikat" required>
            <option value="Sertifikat Peserta"
                {{ old('jenis_sertifikat', $sertifikat->jenis_sertifikat) == 'Sertifikat Peserta' ? 'selected' : '' }}>
                Sertifikat Peserta
            </option>
            <option value="Sertifikat Pemateri"
                {{ old('jenis_sertifikat', $sertifikat->jenis_sertifikat) == 'Sertifikat Pemateri' ? 'selected' : '' }}>
                Sertifikat Pemateri
            </option>
            <option value="Sertifikat Panitia"
                {{ old('jenis_sertifikat', $sertifikat->jenis_sertifikat) == 'Sertifikat Panitia' ? 'selected' : '' }}>
                Sertifikat Panitia
            </option>
        </select>

        <label>Tanggal Terbit</label>
        <input
            type="date"
            name="tanggal_terbit"
            value="{{ old('tanggal_terbit', \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('Y-m-d')) }}"
            required
        >

        <label>Status Sertifikat</label>
        <select name="status" required>
            <option value="Aktif"
                {{ old('status', $sertifikat->status) == 'Aktif' ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="Tidak Aktif"
                {{ old('status', $sertifikat->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('sertifikat.index') }}" class="back">Kembali</a>

    </form>

</div>

</body>
</html>
