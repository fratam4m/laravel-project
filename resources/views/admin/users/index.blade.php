<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* === DEFINISI VARIABEL MODERN === */
        :root {
            --primary-color: #0d6efd; 
            --text-color: #34495e; 
            --light-bg: rgba(255, 255, 255, 0.85); /* Transparansi */
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.15); 
            --transition-speed: 0.3s;
            --sidebar-width-collapsed: 70px; 
            --sidebar-width-expanded: 260px; 
        }

        /* === PERUBAHAN UTAMA: BACKGROUND FOTO DAN FONT === */
        body {
            /* GANTI URL INI DENGAN LINK FOTO ANDA SENDIRI! */
            background-image: url('https://picsum.photos/seed/revisi-akhir/1920/1080'); 
            background-size: cover;
            background-attachment: fixed; 
            background-position: center center;
            font-family: 'Poppins', sans-serif; /* Mengubah font */
            color: var(--text-color);
            transition: margin-left var(--transition-speed);
            background-color: transparent; /* Diperlukan agar gambar terlihat */
        }
        
        /* === SIDEBAR: HOVER-TO-EXPAND DAN TRANSPARANSI === */
        .sidebar {
            height: 100vh;
            background-color: var(--light-bg); 
            backdrop-filter: blur(12px); /* EFEK KACA */
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            padding-top: 20px;
            position: fixed;
            width: var(--sidebar-width-collapsed); /* Default: Ciut (70px) */
            z-index: 1030;
            transition: width var(--transition-speed);
            box-shadow: var(--shadow);
            overflow: hidden; 
        }

        .sidebar:hover {
            width: var(--sidebar-width-expanded); /* Hover: Membesar (260px) */
        }
        
        /* === MAIN CONTENT SHIFT === */
        .main-content {
            margin-left: var(--sidebar-width-collapsed); /* Default: 70px */
            padding: 30px;
            transition: margin-left var(--transition-speed);
            min-height: 100vh;
            /* Layer semi-transparan di atas background */
            background-color: rgba(245, 247, 251, 0.6); 
            backdrop-filter: blur(2px);
        }

        .sidebar:hover ~ .main-content {
            margin-left: var(--sidebar-width-expanded); /* Dorong konten saat sidebar membesar */
        }

        /* === PENYESUAIAN ELEMEN DI DALAM SIDEBAR UNTUK HOVER === */
        .sidebar h2 {
            opacity: 0;
            transition: opacity var(--transition-speed);
        }
        .sidebar:hover h2 {
            opacity: 1; /* Tampilkan Judul saat hover */
            text-align: center;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 30px;
            padding: 0 10px;
            white-space: nowrap;
        }

        .sidebar a {
            /* Penyesuaian agar ikon selalu terlihat */
            display: flex; /* Menggunakan flexbox */
            align-items: center;
            justify-content: center; /* Ikon di tengah saat ciut */
            color: var(--text-color);
            padding: 12px 15px;
            text-decoration: none;
            font-weight: 500;
            transition: all var(--transition-speed);
            border-radius: 8px;
            margin: 4px 12px;
            white-space: nowrap;
        }
        .sidebar:hover a {
             justify-content: flex-start; /* Menu rata kiri saat besar */
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.5);
        }
        
        /* Menyembunyikan teks menu saat ciut (hanya ikon) */
        .sidebar a:not(.active):not(:hover) {
            padding: 12px 0; /* Padding lebih kecil saat ciut */
        }
        .sidebar a span {
            display: none; /* Sembunyikan teks menu */
        }
        .sidebar:hover a span {
            display: inline; /* Tampilkan teks saat hover */
            margin-left: 15px; /* Jarak antara ikon dan teks */
        }

        /* Ikon Logout diposisikan paling bawah di HTML Anda, jadi biarkan saja. */
        
        /* Card Modern dan Transparansi */
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: var(--shadow);
            background-color: rgba(255, 255, 255, 0.95); /* Semi-transparan */
            backdrop-filter: blur(5px);
        }
        
        /* Card Header Modern */
        .card-header-modern {
            background-color: var(--primary-color);
            color: white;
            padding: 1.25rem;
            border-radius: 17px 17px 0 0;
            font-weight: 600;
            font-size: 1.15rem;
        }
        
        /* Mengganti header card default dengan header modern */
        .card h5 {
            display: none; /* Sembunyikan h5 lama */
        }
        .card p.card-text {
            color: #333; /* Memastikan teks di card tidak pudar */
        }

        /* Memastikan tabel terlihat bagus di latar belakang transparan */
        .table {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            overflow: hidden;
        }

    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Menu Admin</h2>
        <a href="{{ route('admin.dashboard') }}" class="active"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
        <a href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> <span>Manajemen User</span></a>
        <a href=""><i class="bi bi-activity"></i> <span>Manajemen Aktivitas</span></a>
        <a href="{{ route('admin.logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           <i class="bi bi-box-arrow-right"></i> <span>Logout</span></a>

<form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
    @csrf
</form>

    </div>

    <div class="main-content">
        <h1 class="mb-4 fw-bold text-primary">Manajemen User</h1>
        <p class="text-secondary">Kelola user yang terdaftar di sistem melalui halaman ini.</p>
        <div class="row mt-4">
            <div class="col-12">
            <div class="card p-4">
                <div class="card-header-modern mb-3">Daftar User</div>
                
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(isset($users) && $users->count())
                <div class="table-responsive">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle me-2"></i> Tambah User</a>
                    <table class="table table-bordered align-middle ">
                    <thead>
                        <tr>
                        <th>NO</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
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
                                        <span class="badge text-bg-primary">Admin</span>
                                    @else
                                        <span class="badge text-bg-secondary">User</span>
                                    @endif
                                @elseif(isset($user->role))
                                    @if(strtolower($user->role) === 'admin')
                                        <span class="badge text-bg-primary">Admin</span>
                                    @else
                                        <span class="badge text-bg-secondary">{{ ucfirst($user->role) }}</span>
                                    @endif
                                @else
                                    <span class="badge text-bg-secondary">User</span>
                                @endif
                            </td>
                            <td class="text-end">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil-square"></i> Edit</a>

                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    </table>
                </div>

                @else
                <p class="text-muted">Tidak ada user yang ditemukan.</p>
                @endif
            </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>