@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-info text-white text-center rounded-top-4">
            <h3 class="mb-0">📋 Detail Aktivitas</h3>
        </div>
        <div class="card-body p-4">
            <div class="mb-3">
                <h5 class="fw-bold text-secondary">Nama Aktivitas</h5>
                <p class="fs-5">{{ $aktivita->nama_aktivitas }}</p>
            </div>

            <div class="mb-3">
                <h5 class="fw-bold text-secondary">Deskripsi</h5>
                <p class="fs-5">{{ $aktivita->deskripsi }}</p>
            </div>

            <div class="mb-3">
                <h5 class="fw-bold text-secondary">Waktu</h5>
                <p class="fs-5">
                    {{ \Carbon\Carbon::parse($aktivita->waktu)->format('d M Y, H:i') }}
                </p>
            </div>

            <div class="mb-3">
                <h5 class="fw-bold text-secondary">Status</h5>
                <span class="badge {{ $aktivita->status == 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }} fs-6 px-3 py-2 rounded-pill">
                    {{ $aktivita->status }}
                </span>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('aktivitas.index') }}" class="btn btn-outline-primary px-4 rounded-3">
                    ← Kembali ke Daftar Aktivitas
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #f0f9ff, #e8f0fe);
        font-family: 'Poppins', sans-serif;
    }
    .card {
        max-width: 600px;
        margin: auto;
    }
</style>
@endsection
