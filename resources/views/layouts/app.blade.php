<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio TAMM</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <h1>Portofolio TAMM</h1>
        <ul>
            <li>
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('data-diri') }}" class="{{ request()->routeIs('data-diri') ? 'active' : '' }}">
                    Portofolio
                </a>
            </li>
            <li>
                <!-- Perbaikan di sini -->
                <a href="{{ route('aktivitas.index') }}" class="{{ request()->routeIs('aktivitas.*') ? 'active' : '' }}">
                    Aktivitas
                </a>
            </li>
            <li>
                <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                    Kontak
                </a>
            </li>
        </ul>
    </nav>

    <!-- Konten -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; {{ date('Y') }} Portofolio TAMM. Semua hak dilindungi.</p>
    </footer>
</body>
</html>
