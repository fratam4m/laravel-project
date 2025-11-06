@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h3 class="mb-0">✏️ Edit Aktivitas</h3>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('aktivitas.update', $aktivita->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Aktivitas:</label>
                    <input type="text" name="nama_aktivitas" value="{{ $aktivita->nama_aktivitas }}" class="form-control rounded-3 shadow-sm" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi:</label>
                    <textarea name="deskripsi" rows="3" class="form-control rounded-3 shadow-sm" required>{{ $aktivita->deskripsi }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Waktu:</label>
                    <input type="datetime-local" name="waktu" value="{{ date('Y-m-d\TH:i', strtotime($aktivita->waktu)) }}" class="form-control rounded-3 shadow-sm" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status:</label>
                    <select name="status" class="form-select rounded-3 shadow-sm">
                        <option value="Belum Selesai" {{ $aktivita->status == 'Belum Selesai' ? 'selected' : '' }}>Belum Selesai</option>
                        <option value="Selesai" {{ $aktivita->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('aktivitas.index') }}" class="btn btn-outline-secondary px-4 rounded-3">
                        ← Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-4 rounded-3">
                        💾 Update Aktivitas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
        font-family: 'Poppins', sans-serif;
    }
    .card {
        max-width: 650px;
        margin: auto;
    }
</style>
@endsection
