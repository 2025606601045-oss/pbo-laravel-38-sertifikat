<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta - UMPRI CERTIFICATE</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            padding: 35px;
            color: #172b4d;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 13px;
        }

        h2 {
            margin-bottom: 10px;
        }

        .description {
            color: #667085;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .button {
            background: #155eef;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        .back {
            text-decoration: none;
            color: #475467;
            margin-left: 12px;
        }

        .error {
            color: #b42318;
            font-size: 13px;
            display: block;
            margin-top: -15px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Peserta</h2>

    <p class="description">
        Perbarui informasi peserta UMPRI.
    </p>

    <form action="{{ route('peserta.update', $peserta) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Nama Lengkap</label>
        <input type="text" name="nama"
               value="{{ old('nama', $peserta->nama) }}">

        @error('nama')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>NPM</label>
        <input type="text" name="npm"
               value="{{ old('npm', $peserta->npm) }}">

        @error('npm')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email', $peserta->email) }}">

        @error('email')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Nomor HP</label>
        <input type="text" name="no_hp"
               value="{{ old('no_hp', $peserta->no_hp) }}">

        @error('no_hp')
            <span class="error">{{ $message }}</span>
        @enderror

        <label>Program Studi</label>
        <input type="text" name="program_studi"
               value="{{ old('program_studi', $peserta->program_studi) }}">

        @error('program_studi')
            <span class="error">{{ $message }}</span>
        @enderror

        <button type="submit" class="button">
            Simpan Perubahan
        </button>

        <a href="{{ route('peserta.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
