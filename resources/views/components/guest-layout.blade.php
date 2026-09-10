<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIRA - Digitalisasi Layanan RT/RW' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        * { box-sizing: border-box; }
        body {
            background-color: #0c0f17;
            color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0; padding: 0;
            min-height: 100vh;
        }
        .bg-dot-grid {
            background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .sira-input {
            background-color: #161d2e !important;
            border: 1.5px solid #1e2638 !important;
            color: #ffffff !important;
            transition: all 0.2s ease;
        }
        .sira-input::placeholder { color: #4b5778 !important; }
        .sira-input:focus {
            border-color: #ec4899 !important;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.18) !important;
            outline: none !important;
        }
        .brand-gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #facc15 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .brand-gradient-btn {
            background: linear-gradient(135deg, #ec4899 0%, #facc15 100%);
            color: #0c0f17 !important;
            font-weight: 900;
            transition: filter 0.2s, transform 0.2s;
        }
        .brand-gradient-btn:hover {
            filter: brightness(1.12);
            transform: translateY(-1px);
        }
        /* Legacy compat for login/register pages */
        .auth-card-bg {
            background: rgba(18, 23, 34, 0.9) !important;
            border: 1px solid #1e2638 !important;
        }
        .auth-input {
            background-color: #161d2e !important;
            border: 1.5px solid #1e2638 !important;
            color: #ffffff !important;
        }
        .auth-input::placeholder { color: #4b5778 !important; }
        .auth-input:focus {
            border-color: #ec4899 !important;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.18) !important;
            outline: none !important;
        }
    </style>
</head>
<body class="bg-dot-grid flex flex-col min-h-screen" style="selection-color: white; background-color: #0c0f17;">

    <!-- Ambient Glow Blobs -->
    <div style="position:fixed;top:-80px;left:-80px;width:500px;height:500px;background:rgba(236,72,153,0.12);border-radius:9999px;filter:blur(140px);pointer-events:none;z-index:0;"></div>
    <div style="position:fixed;bottom:-80px;right:-60px;width:400px;height:400px;background:rgba(250,204,21,0.08);border-radius:9999px;filter:blur(140px);pointer-events:none;z-index:0;"></div>
    <div style="position:fixed;top:40%;left:50%;transform:translate(-50%,-50%);width:700px;height:350px;background:rgba(236,72,153,0.04);border-radius:9999px;filter:blur(120px);pointer-events:none;z-index:0;"></div>

    <!-- Header -->
    <header class="py-5 px-6 sm:px-10 max-w-7xl w-full mx-auto flex justify-between items-center relative z-20">
        <a href="/" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-2xl p-0.5 transition-all duration-300 group-hover:scale-105"
                 style="background: linear-gradient(135deg, #ec4899, #facc15); box-shadow: 0 4px 20px rgba(236,72,153,0.3);">
                <div class="w-full h-full rounded-[14px] flex items-center justify-center font-black text-xl"
                     style="background-color: #0c0f17; color: #facc15;">S</div>
            </div>
            <div>
                <span class="text-lg font-black brand-gradient-text leading-none block">SIRA RT 05</span>
                <span class="text-[9px] font-bold uppercase tracking-widest" style="color: #4b5778;">Kelurahan Mandiri</span>
            </div>
        </a>

        <a href="/" class="flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold transition-all duration-200"
           style="background-color: rgba(255,255,255,0.04); border: 1px solid #1e2638; color: #94a3b8;"
           onmouseover="this.style.color='#f1f5f9';this.style.borderColor='#2d3a52';"
           onmouseout="this.style.color='#94a3b8';this.style.borderColor='#1e2638';">
            <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Beranda</span>
        </a>
    </header>

    <!-- Main Auth Area -->
    <main class="flex-grow flex items-center justify-center p-4 sm:p-6 relative z-20 py-6">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="py-5 text-center text-[11px] font-medium relative z-20" style="color: #334155;">
        &copy; {{ date('Y') }} SIRA Digital &bull; RT 05 / RW 02 Kelurahan Mandiri
    </footer>

</body>
</html>
