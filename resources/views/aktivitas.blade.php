<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi CRUD Aktivitas</title>
    <!-- Link Tailwind CSS CDN (untuk styling) -->
    <script src="[https://cdn.tailwindcss.com](https://cdn.tailwindcss.com)"></script>
    <style>
        @import url('[https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap](https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap)');
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 sm:p-8">
        <!-- Notifikasi di sini -->
        @if (session('success'))
            <div id="notification-message" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-lg shadow-md" role="alert">
                <p class="font-bold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>
            <script>
                // Hilangkan pesan notifikasi setelah 5 detik
                setTimeout(() => {
                    const el = document.getElementById('notification-message');
                    if (el) el.remove();
                }, 5000);
            </script>
        @endif

        @yield('content')
    </div>
</body>
</html>