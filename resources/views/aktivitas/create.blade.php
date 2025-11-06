@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Aktivitas Baru</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 50px auto;
        }

        h2 {
            color: #007bff;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            font-weight: 600;
            margin-top: 15px;
        }

        input[type="text"],
        input[type="datetime-local"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border-radius: 10px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }

        input:focus,
        textarea:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.4);
        }

        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #777;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>📝 Tambah Aktivitas Baru</h2>

    {{-- Form tambah aktivitas --}}
    <form action="{{ route('aktivitas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_aktivitas">Nama Aktivitas:</label>
            <input type="text" id="nama_aktivitas" name="nama_aktivitas" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi">Deskripsi:</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" required></textarea>
        </div>

        <div class="mb-4">
            <label for="waktu">Waktu:</label>
            <input type="datetime-local" id="waktu" name="waktu" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('aktivitas.index') }}" class="btn btn-secondary">← Kembali</a>
            <button type="submit" class="btn btn-primary">💾 Simpan</button>
        </div>
    </form>
</div>

<footer>
    &copy; {{ date('Y') }} Portofolio TAMM | Tambah Aktivitas
</footer>

</body>
</html>
@endsection
