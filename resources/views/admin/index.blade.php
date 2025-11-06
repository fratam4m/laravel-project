<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #333;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #e0e0e0;
            padding-top: 20px;
            position: fixed;
            width: 240px;
        }

        .sidebar h2 {
            text-align: center;
            color: #0d6efd;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #333;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
            border-radius: 8px;
            margin: 4px 12px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #0d6efd;
            color: white;
        }

        /* Main content */
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .card h5 {
            color: #0d6efd;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 15px 0;
            color: #777;
            margin-top: 40px;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Menu Admin</h2>
        <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('admin.users.index') }}">Manajemen User</a>
        <a href="">Manajemen Aktivitas</a>
        <a href="{{ route('admin.logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="bi bi-box-arrow-right"></i> Logout</a>

<form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
    @csrf
</form>

    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="mb-4 fw-bold text-primary">Dashboard Admin</h1>
        <p class="text-secondary">Selamat datang di halaman utama Admin. Gunakan panel ini untuk mengatur user dan mengelola aktivitas.</p>

        {{-- <div class="row mt-4">
            <div class="col-12">
            <div class="card p-4">
                <h5 class="mb-3">Daftar User</h5>

                 @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(isset($users) && $users->count())
                <div class="table-responsive">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">Tambah User</a>
                    <table class="table table-bordered align-middle ">
                    <thead>
                        <tr>
                        <th>NO</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Admin</th>
                        <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if(isset($user->is_admin))
                                    @if($user->is_admin)
                                        <span>Yes</span>
                                    @else
                                        <span>No</span>
                                    @endif
                                @elseif(isset($user->role))
                                    @if(strtolower($user->role) === 'admin')
                                        <span>admin</span>
                                    @else
                                        <span>{{ ucfirst($user->role) }}</span>
                                    @endif
                                @else
                                    <span class="text-muted">user</span>
                                @endif
                            </td>
                            <td class="text-end">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-primary me-2">Update</a>

                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info mb-0">Belum ada user yang tersimpan.</div>
                @endif
            </div>
            </div>
        </div> --}}
    </div>
</body>
</html>
