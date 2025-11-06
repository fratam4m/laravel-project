@extends('layouts.app')

@section('content')
<div class="container py-4 aktivitas-container">
    <div class="card shadow-lg border-0 p-4">
        <h2 class="mb-4 text-center text-primary fw-bold">📋 Daftar Aktivitas</h2>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert alert-success text-center fw-semibold">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tombol tambah aktivitas --}}
        <div class="text-end mb-3">
            <a href="{{ route('aktivitas.create') }}" class="btn btn-primary shadow-sm">
                + Tambah Aktivitas
            </a>
        </div>

        {{-- Tabel daftar aktivitas --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle table-bordered text-center">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Aktivitas</th>
                        <th>Deskripsi</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aktivitas as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $item->nama_aktivitas }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 50) }}</td>
                            <td><span class="badge bg-info text-dark">{{ $item->waktu }}</span></td>
                            <td>
                                @if($item->status == 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($item->status == 'Berjalan')
                                    <span class="badge bg-warning text-dark">Berjalan</span>
                                @else
                                    <span class="badge bg-secondary">Belum Mulai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('aktivitas.show', $item->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
