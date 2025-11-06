<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Saya</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header dengan gradasi biru */
        header {
            background: linear-gradient(135deg, #4c56af, #4385ca);
            color: white;
            text-align: center;
            padding: 40px 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Navigasi */
        nav {
            background-color: #ffffff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            margin-bottom: 30px;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 12px 10px;
            margin: 0;
        }

        nav ul li {
            margin: 5px 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            font-size: 1rem;
            padding: 8px 14px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        nav ul li a:hover {
            color: #fff;
            background: linear-gradient(135deg, #4c56af, #4385ca);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        nav ul li.active a {
            color: #fff;
            background: linear-gradient(135deg, #4c56af, #4385ca);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
        }

        /* Responsif untuk HP */
        @media (max-width: 768px) {
            header h1 {
                font-size: 2rem;
            }
            nav ul {
                flex-direction: column;
                align-items: center;
            }
            nav ul li {
                margin: 8px 0;
            }
        }

        main {
            flex: 1;
            padding: 30px 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to My Portofolio</h1>
    </header>

    <nav>
        <ul>
            <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                <a href="{{ route('beranda') }}"><i class="bi bi-house"></i> Beranda</a>
            </li>
            <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
                <a href="{{ route('datadiri') }}"><i class="bi bi-person"></i> Data Diri</a>
            </li>
            <li class="{{ request()->routeIs('aktivitas.index') ? 'active' : '' }}">
                <a href="{{ route('aktivitas.index') }}"><i class="bi bi-list-task"></i> Aktivitas</a>
            </li>
            <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                <a href="{{ route('kontak') }}"><i class="bi bi-envelope"></i> Kontak</a>
            </li>
        </ul>
    </nav>

    <main>
        <div class="container">
            <!-- Isi konten halaman di sini -->
        </div>
    </main>
</body>
</html>
