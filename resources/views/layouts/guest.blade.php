<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIRA - Digitalisasi Layanan RT/RW' }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN for instant robust styling + Vite fallback -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        pinkblush: {
                            50: '#fdf2f8',
                            100: '#fce7f3',
                            200: '#fbcfe8',
                            300: '#f9a8d4',
                            400: '#f472b6',
                            500: '#ec4899',
                            600: '#db2777',
                        },
                        butter: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#fde047',
                            400: '#facc15',
                            500: '#eab308',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 via-white to-amber-50 font-sans min-h-screen text-slate-800 flex flex-col justify-between antialiased selection:bg-pink-200 selection:text-pink-900">
    
    <!-- Top Decorative Gradient Glow -->
    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-pink-200/40 via-amber-100/30 to-transparent blur-3xl pointer-events-none -z-10"></div>

    <header class="py-6 px-4 sm:px-8 max-w-7xl w-full mx-auto flex justify-between items-center">
        <a href="/" class="flex items-center gap-3 group">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-pink-500 to-amber-400 p-0.5 shadow-md group-hover:scale-105 transition-transform duration-300">
                <div class="w-full h-full bg-white rounded-[14px] flex items-center justify-center font-extrabold text-pink-600 text-xl tracking-tight">
                    S
                </div>
            </div>
            <div>
                <span class="text-xl font-bold bg-gradient-to-r from-pink-600 to-amber-600 bg-clip-text text-transparent block">SIRA RT 05</span>
                <span class="text-xs text-slate-500 font-medium">Sistem Informasi & Pelaporan Warga</span>
            </div>
        </a>
    </header>

    <main class="flex-grow flex items-center justify-center p-4">
        {{ $slot }}
    </main>

    <footer class="py-6 text-center text-xs text-slate-400 font-medium">
        &copy; {{ date('Y') }} SIRA RT 05 / RW 02. Minimalis Premium Layanan Digital Warga.
    </footer>

</body>
</html>
