<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIRA - Masuk Akun Warga' }}</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        body {
            background-color: #080b11 !important;
            color: #f1f5f9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            margin: 0;
            padding: 0;
        }

        .auth-card-bg {
            background-color: #0f1420 !important;
            border: 1px solid #1e293b !important;
        }

        .auth-input {
            background-color: #171f30 !important;
            border: 1px solid #28354d !important;
            color: #ffffff !important;
        }
        .auth-input:focus {
            border-color: #ec4899 !important;
            box-shadow: 0 0 0 2px rgba(236, 72, 153, 0.3) !important;
            outline: none !important;
        }

        .brand-gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #facc15 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-gradient-btn {
            background: linear-gradient(135deg, #ec4899 0%, #facc15 100%) !important;
            color: #090d16 !important;
            font-weight: 900 !important;
        }
        .brand-gradient-btn:hover {
            filter: brightness(1.1);
        }
    </style>
</head>
<body class="min-h-full flex flex-col justify-between relative selection:bg-pink-500 selection:text-white overflow-x-hidden">
    
    <!-- Ambient Glow Background (Persis Landing Page) -->
    <div style="position: fixed; top: 10%; left: 15%; width: 500px; height: 500px; background: rgba(236,72,153,0.12); border-radius: 9999px; filter: blur(160px); pointer-events: none; z-index: 0;"></div>
    <div style="position: fixed; bottom: 10%; right: 15%; width: 500px; height: 500px; background: rgba(250,204,21,0.08); border-radius: 9999px; filter: blur(160px); pointer-events: none; z-index: 0;"></div>

    <!-- Header Simple -->
    <header class="py-6 px-6 sm:px-10 max-w-7xl w-full mx-auto flex items-center justify-between relative z-20">
        <a href="/" class="flex items-center gap-3.5 group">
            <div class="w-10 h-10 rounded-2xl p-0.5 shadow-lg shadow-pink-500/25 transition duration-300 group-hover:scale-105"
                 style="background: linear-gradient(135deg, #ec4899, #facc15);">
                <div class="w-full h-full rounded-[14px] flex items-center justify-center font-black text-xl"
                     style="background-color: #080b11; color: #facc15;">
                    S
                </div>
            </div>
            <div>
                <span class="text-xl font-black brand-gradient-text leading-none block">SIRA RT 05</span>
                <span class="text-[9px] text-slate-400 font-extrabold uppercase tracking-widest">Kelurahan Mandiri</span>
            </div>
        </a>

        <a href="/" class="px-4 py-2 rounded-full border border-slate-700 hover:border-slate-500 text-slate-300 hover:text-white text-xs font-bold transition flex items-center gap-2"
           style="background-color: rgba(255, 255, 255, 0.05);">
            <span>&larr;</span>
            <span>Kembali ke Beranda</span>
        </a>
    </header>

    <!-- Main Auth Container Slot -->
    <main class="flex-grow flex items-center justify-center p-4 sm:p-6 relative z-20">
        {{ $slot }}
    </main>

    <!-- Simple Footer -->
    <footer class="py-6 text-center text-xs text-slate-500 font-medium relative z-20">
        &copy; {{ date('Y') }} SIRA Digital. Layanan Administrasi &amp; Transparansi Warga RT 05 / RW 02.
    </footer>

</body>
</html>
