<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIRA — Sistem Informasi Digital RT 05 / RW 02</title>
    <meta name="description" content="SIRA adalah platform digital pintar untuk warga RT 05 / RW 02 Kelurahan Mandiri. Urus surat pengantar, sampaikan aspirasi & pengaduan, dan cek transparansi kas iuran RT secara instan.">

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,700&display=swap" rel="stylesheet">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            dark: '#0c0f17',
                            card: '#121722',
                            border: '#1e2638',
                            pink: '#ec4899',
                            pinkHover: '#db2777',
                            yellow: '#facc15',
                            yellowHover: '#eab308',
                        }
                    },
                    borderRadius: {
                        '4xl': '2rem',
                        '5xl': '2.5rem',
                        '6xl': '3.2rem',
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        /* Noise subtle overlay */
        .bg-grid-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        /* Marquee ticker */
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 24s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        /* Float animation */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(1deg); }
        }
        .animate-float {
            animation: floatSlow 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-brand-dark text-slate-100 font-sans antialiased selection:bg-brand-pink selection:text-white"
    x-data="{
        navScrolled: false,
        mobileOpen: false,
        tabActive: 'surat',
        stats: { warga: 0, surat: 0, pengaduan: 0, kas: 0 },
        statsTriggered: false,
        startCounter() {
            if (this.statsTriggered) return;
            this.statsTriggered = true;
            const duration = 1500;
            const frameRate = 1000 / 60;
            const totalFrames = Math.round(duration / frameRate);
            let frame = 0;
            const timer = setInterval(() => {
                frame++;
                const progress = frame / totalFrames;
                const ease = 1 - Math.pow(1 - progress, 3);
                this.stats.warga = Math.round(248 * ease);
                this.stats.surat = Math.round(180 * ease);
                this.stats.pengaduan = Math.round(98 * ease);
                this.stats.kas = Math.round(100 * ease);
                if (frame === totalFrames) clearInterval(timer);
            }, frameRate);
        }
    }"
    @scroll.window="navScrolled = (window.pageYOffset > 30)"
    x-init="setTimeout(() => startCounter(), 400)"
>

    <!-- Top Glow Ambient Elements -->
    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-96 bg-gradient-to-b from-brand-pink/15 via-brand-yellow/5 to-transparent blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed -top-40 -left-20 w-96 h-96 bg-brand-pink/20 rounded-full blur-[120px] pointer-events-none -z-10"></div>
    <div class="fixed top-1/3 -right-20 w-80 h-80 bg-brand-yellow/15 rounded-full blur-[120px] pointer-events-none -z-10"></div>

    <!-- ======================================================== -->
    <!-- FLOATING CAPSULE NAVIGATION                              -->
    <!-- ======================================================== -->
    <header class="fixed top-5 inset-x-0 z-50 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto">
            <div class="relative flex items-center justify-between px-5 py-3 rounded-full transition-all duration-300 border"
                :class="navScrolled ? 'bg-brand-card/90 backdrop-blur-xl border-slate-700/80 shadow-2xl shadow-black/50 py-2.5' : 'bg-slate-900/60 backdrop-blur-md border-white/10'">
                
                <!-- Logo -->
                <a href="#" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-brand-pink via-rose-400 to-brand-yellow flex items-center justify-center p-0.5 shadow-md shadow-brand-pink/30 group-hover:scale-105 transition duration-200">
                        <div class="w-full h-full bg-brand-dark rounded-full flex items-center justify-center text-brand-yellow font-black text-sm">
                            S
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold tracking-tight text-base text-white flex items-center gap-1.5 leading-none">
                            SIRA
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-yellow animate-ping"></span>
                        </span>
                        <span class="text-[9px] uppercase tracking-widest text-slate-400 font-semibold leading-tight mt-0.5">RT 05 / RW 02</span>
                    </div>
                </a>

                <!-- Nav Links Desktop -->
                <nav class="hidden md:flex items-center gap-1.5 bg-white/5 border border-white/5 px-3 py-1 rounded-full text-xs font-medium text-slate-300">
                    <a href="#fitur" class="px-3.5 py-1.5 rounded-full hover:text-white hover:bg-white/10 transition">Fitur Utama</a>
                    <a href="#solusi" class="px-3.5 py-1.5 rounded-full hover:text-white hover:bg-white/10 transition">Layanan Digital</a>
                    <a href="#alur" class="px-3.5 py-1.5 rounded-full hover:text-white hover:bg-white/10 transition">Cara Pakai</a>
                    <a href="#faq" class="px-3.5 py-1.5 rounded-full hover:text-white hover:bg-white/10 transition">Tanya Jawab</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}"
                            class="px-4 sm:px-5 py-2 rounded-full bg-gradient-to-r from-brand-pink to-brand-yellow text-slate-950 font-bold text-xs hover:brightness-110 transition shadow-lg shadow-brand-pink/25 flex items-center gap-1.5">
                            <span>Buka Dashboard</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="hidden sm:inline-flex px-4 py-2 rounded-full text-xs font-bold text-slate-300 hover:text-white hover:bg-white/5 transition">
                            Masuk Warga
                        </a>
                        <a href="{{ route('register') }}"
                            class="px-4 sm:px-5 py-2 rounded-full bg-brand-yellow hover:bg-brand-yellowHover text-slate-950 font-extrabold text-xs transition shadow-lg shadow-brand-yellow/20 flex items-center gap-1">
                            <span>Daftar Akun</span>
                            <span class="text-sm leading-none">↗</span>
                        </a>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-full text-slate-300 hover:text-white hover:bg-white/10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown -->
            <div x-show="mobileOpen" x-cloak x-transition class="md:hidden mt-2 p-4 rounded-3xl bg-brand-card border border-white/10 shadow-2xl backdrop-blur-xl flex flex-col gap-3">
                <a href="#fitur" @click="mobileOpen = false" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Fitur Utama</a>
                <a href="#solusi" @click="mobileOpen = false" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Layanan Digital</a>
                <a href="#alur" @click="mobileOpen = false" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Cara Pakai</a>
                <a href="#faq" @click="mobileOpen = false" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/5">Tanya Jawab</a>
                @guest
                    <div class="pt-2 border-t border-white/10 flex gap-2">
                        <a href="{{ route('login') }}" class="flex-1 py-2.5 text-center rounded-xl bg-white/5 text-xs font-bold text-slate-200">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 py-2.5 text-center rounded-xl bg-brand-yellow text-xs font-bold text-slate-950">Daftar</a>
                    </div>
                @endguest
            </div>
        </div>
    </header>


    <!-- ======================================================== -->
    <!-- HERO SECTION (STYLE REFERENSI 1 & 2: WHITE CONTAINER)     -->
    <!-- ======================================================== -->
    <section class="pt-28 sm:pt-36 pb-12 px-3 sm:px-6">
        <div class="max-w-6xl mx-auto">
            
            <!-- Top White Island Container (seperti style referensi 1 & 2) -->
            <div class="relative bg-white text-slate-900 rounded-[2.5rem] sm:rounded-6xl p-6 sm:p-12 lg:p-16 shadow-2xl overflow-hidden border border-slate-200/80">
                
                <!-- Floating Decorative Tag Pills -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-8 sm:mb-12">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-yellow/20 border border-brand-yellow/50 text-slate-900 text-xs font-extrabold tracking-wide uppercase">
                        <span class="w-2 h-2 rounded-full bg-brand-yellow"></span>
                        Sistem Informasi RT &bull; RW Modern
                    </div>
                    <div class="hidden sm:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-xs font-bold text-slate-600">
                        <span>⭐</span> 100% Bebas Ribet & Berkas Fisik
                    </div>
                </div>

                <!-- Main Hero Headline -->
                <div class="max-w-4xl mx-auto text-center">
                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-slate-950 leading-[1.08] mb-6">
                        Pengurusan RT Lebih Cepat,
                        <span class="relative inline-block text-transparent bg-clip-text bg-gradient-to-r from-brand-pink to-rose-600">
                            Terbuka
                        </span>
                        &amp;
                        <span class="relative inline-block text-slate-950">
                            Tanpa Antre
                            <span class="absolute -bottom-1 inset-x-0 h-3 bg-brand-yellow/40 -rotate-1 -z-10 rounded-full"></span>
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto font-medium leading-relaxed mb-8 sm:mb-10">
                        Ajukan surat pengantar resmi RT, lapor aduan lingkungan secara transparan, dan pantau catatan iuran bulanan dari genggaman ponselmu 24 jam.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 mb-12">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}"
                                class="px-8 py-4 rounded-full bg-slate-950 hover:bg-slate-800 text-white font-extrabold text-sm sm:text-base transition-all shadow-xl shadow-slate-950/20 hover:scale-[1.02] flex items-center gap-2">
                                <span>Masuk ke Dashboard</span>
                                <span>&rarr;</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                                class="px-8 py-4 rounded-full bg-brand-yellow hover:bg-brand-yellowHover text-slate-950 font-extrabold text-sm sm:text-base transition-all shadow-xl shadow-brand-yellow/30 hover:scale-[1.02] flex items-center gap-2">
                                <span>Mulai Sebagai Warga</span>
                                <span class="text-lg leading-none">↗</span>
                            </a>
                            <a href="{{ route('login') }}"
                                class="px-7 py-4 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-sm sm:text-base transition border border-slate-200">
                                Login Pengurus RT
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Showcase Cards Grid inside White Container (Bento Style ala referensi) -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-6 pt-4">
                    
                    <!-- Bento 1: Surat Pengantar Preview Card -->
                    <div class="md:col-span-7 bg-slate-950 text-white rounded-3xl sm:rounded-5xl p-6 sm:p-8 flex flex-col justify-between relative overflow-hidden group">
                        <div class="absolute -right-8 -top-8 w-44 h-44 bg-brand-pink/25 rounded-full blur-3xl group-hover:scale-125 transition duration-500"></div>
                        
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 rounded-full bg-white/10 text-brand-yellow text-[11px] font-extrabold uppercase tracking-wider">
                                    Dokumen Resmi
                                </span>
                                <span class="text-xs text-slate-400 font-mono">Format PDF Auto-Stamp</span>
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-2">
                                Cetak Surat Pengantar dalam Hitungan Menit
                            </h3>
                            <p class="text-slate-400 text-xs sm:text-sm font-medium leading-relaxed max-w-md">
                                Lengkap dengan stempel digital QR & tanda tangan Ketua RT. Langsung siap cetak atau download PDF tanpa nunggu tatap muka.
                            </p>
                        </div>

                        <!-- Mini Mockup Box -->
                        <div class="mt-6 bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                            <div class="flex items-center justify-between mb-2 pb-2 border-b border-white/10 text-xs">
                                <span class="font-bold text-slate-300">SURAT PENGANTAR SKCK</span>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-400/20 text-emerald-300 font-bold text-[10px]">🟢 Disetujui</span>
                            </div>
                            <div class="text-[11px] text-slate-400 flex items-center justify-between">
                                <span>No: 470/015/RT05/RW02/VIII/2026</span>
                                <span class="text-brand-yellow font-bold">Siap Cetak PDF &rarr;</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bento 2: Transparansi Pengaduan (Pink Card) -->
                    <div class="md:col-span-5 bg-gradient-to-br from-pink-500 via-brand-pink to-rose-600 text-white rounded-3xl sm:rounded-5xl p-6 sm:p-8 flex flex-col justify-between relative overflow-hidden">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center text-2xl mb-4 backdrop-blur-md">
                                📢
                            </div>
                            <h3 class="text-xl sm:text-2xl font-extrabold mb-2 leading-snug">
                                Lapor Aspirasi &amp; Aduan Transparan
                            </h3>
                            <p class="text-pink-100 text-xs sm:text-sm leading-relaxed">
                                Pantau status tindak lanjut penanganan masalah lingkungan secara terbuka hingga selesai.
                            </p>
                        </div>

                        <div class="mt-6 flex items-center gap-3 bg-slate-950/30 rounded-2xl p-3 backdrop-blur-sm border border-white/10">
                            <div class="w-10 h-10 rounded-xl bg-brand-yellow text-slate-950 flex items-center justify-center font-black text-sm">
                                98%
                            </div>
                            <div class="text-xs">
                                <div class="font-bold text-white">Respon Cepat Pengurus</div>
                                <div class="text-pink-200 text-[11px]">Rata-rata tindak lanjut 1x24 Jam</div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- STATS COUNTER BAR (MIRIP REFERENSI 1: 2000+ 10+ 800+)    -->
    <!-- ======================================================== -->
    <section class="py-8 px-4">
        <div class="max-w-5xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 bg-brand-card/80 border border-slate-800 rounded-3xl sm:rounded-full p-6 sm:p-7 text-center backdrop-blur-md">
                
                <div class="border-r border-slate-800/80 last:border-none">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                        <span x-text="stats.warga">0</span><span class="text-brand-pink">+</span>
                    </div>
                    <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-1">Warga Terdaftar</div>
                </div>

                <div class="border-r border-slate-800/80 last:border-none">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                        <span x-text="stats.surat">0</span><span class="text-brand-yellow">+</span>
                    </div>
                    <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-1">Surat Diterbitkan</div>
                </div>

                <div class="border-r border-slate-800/80 last:border-none">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                        <span x-text="stats.pengaduan">0</span><span class="text-emerald-400">%</span>
                    </div>
                    <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-1">Aduan Tuntas</div>
                </div>

                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                        <span x-text="stats.kas">0</span><span class="text-brand-yellow">%</span>
                    </div>
                    <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-1">Transparansi Kas</div>
                </div>

            </div>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- MARQUEE RUNNING TEXT (INNOVATE + INSPIRE + CREATE STYLE) -->
    <!-- ======================================================== -->
    <div class="py-5 overflow-hidden border-y border-white/5 bg-slate-900/40 my-6">
        <div class="animate-marquee whitespace-nowrap flex items-center gap-8 text-xs sm:text-sm font-extrabold uppercase tracking-widest text-slate-400">
            <span class="flex items-center gap-3 text-white">
                <span class="w-2 h-2 rounded-full bg-brand-pink"></span> Layanan Surat Pengantar Mandiri
            </span>
            <span class="text-brand-yellow">&bull;</span>
            <span class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-brand-yellow"></span> Transparansi Uang Kas &amp; Iuran
            </span>
            <span class="text-brand-pink">&bull;</span>
            <span class="flex items-center gap-3 text-white">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Pengaduan Fasilitas Lingkungan 24/7
            </span>
            <span class="text-brand-yellow">&bull;</span>
            <span class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-brand-pink"></span> Notifikasi Status Instan via Web
            </span>
            <span class="text-brand-pink">&bull;</span>
            <span class="flex items-center gap-3 text-white">
                <span class="w-2 h-2 rounded-full bg-brand-yellow"></span> Rukun Tetangga 05 / RW 02 Kebayoran
            </span>
            <span class="text-brand-yellow">&bull;</span>
            
            <!-- Duplikasi loop untuk efek seamless -->
            <span class="flex items-center gap-3 text-white">
                <span class="w-2 h-2 rounded-full bg-brand-pink"></span> Layanan Surat Pengantar Mandiri
            </span>
            <span class="text-brand-yellow">&bull;</span>
            <span class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-brand-yellow"></span> Transparansi Uang Kas &amp; Iuran
            </span>
            <span class="text-brand-pink">&bull;</span>
            <span class="flex items-center gap-3 text-white">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Pengaduan Fasilitas Lingkungan 24/7
            </span>
            <span class="text-brand-yellow">&bull;</span>
            <span class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-brand-pink"></span> Notifikasi Status Instan via Web
            </span>
            <span class="text-brand-pink">&bull;</span>
            <span class="flex items-center gap-3 text-white">
                <span class="w-2 h-2 rounded-full bg-brand-yellow"></span> Rukun Tetangga 05 / RW 02 Kebayoran
            </span>
            <span class="text-brand-yellow">&bull;</span>
        </div>
    </div>


    <!-- ======================================================== -->
    <!-- FITUR UNGGULAN (OUR SERVICES STYLE DENGAN TAB PILIH)    -->
    <!-- ======================================================== -->
    <section id="fitur" class="py-16 sm:py-24 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-pink/15 border border-brand-pink/30 text-brand-pink text-xs font-extrabold uppercase tracking-wider mb-3">
                        Ekosistem SIRA
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white">
                        Layanan Lingkungan dalam
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-yellow to-amber-400">
                            Satu Sentuhan
                        </span>
                    </h2>
                </div>
                <p class="text-slate-400 text-sm max-w-sm font-medium">
                    Semua modul dirancang terintegrasi agar Ketua RT, pengurus, dan seluruh warga memiliki akses yang sama cepat dan terpercaya.
                </p>
            </div>

            <!-- Features Grid (Style Card seperti referensi 1 "Our Services") -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                
                <!-- Left Column: Interactive List Accordion / Pill Selector -->
                <div class="lg:col-span-5 flex flex-col gap-3">
                    
                    <button @click="tabActive = 'surat'"
                        class="text-left p-5 rounded-3xl border transition-all duration-300 flex items-center justify-between group"
                        :class="tabActive === 'surat' ? 'bg-brand-card border-brand-pink shadow-xl shadow-brand-pink/10' : 'bg-brand-card/40 border-slate-800 hover:border-slate-700'">
                        <div class="flex items-center gap-4">
                            <span class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-sm"
                                :class="tabActive === 'surat' ? 'bg-brand-pink text-white' : 'bg-slate-800 text-slate-400'">
                                01
                            </span>
                            <div>
                                <h4 class="font-extrabold text-base text-white">Pengajuan Surat Pengantar</h4>
                                <p class="text-xs text-slate-400 mt-0.5">KTP, SKCK, Domisili, Kelahiran</p>
                            </div>
                        </div>
                        <span class="text-lg transition transform group-hover:translate-x-1"
                            :class="tabActive === 'surat' ? 'text-brand-pink font-bold' : 'text-slate-600'">&rarr;</span>
                    </button>

                    <button @click="tabActive = 'pengaduan'"
                        class="text-left p-5 rounded-3xl border transition-all duration-300 flex items-center justify-between group"
                        :class="tabActive === 'pengaduan' ? 'bg-brand-card border-brand-yellow shadow-xl shadow-brand-yellow/10' : 'bg-brand-card/40 border-slate-800 hover:border-slate-700'">
                        <div class="flex items-center gap-4">
                            <span class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-sm"
                                :class="tabActive === 'pengaduan' ? 'bg-brand-yellow text-slate-950 font-black' : 'bg-slate-800 text-slate-400'">
                                02
                            </span>
                            <div>
                                <h4 class="font-extrabold text-base text-white">Lapor Pengaduan Warga</h4>
                                <p class="text-xs text-slate-400 mt-0.5">Lengkap bukti foto & tanggapan RT</p>
                            </div>
                        </div>
                        <span class="text-lg transition transform group-hover:translate-x-1"
                            :class="tabActive === 'pengaduan' ? 'text-brand-yellow font-bold' : 'text-slate-600'">&rarr;</span>
                    </button>

                    <button @click="tabActive = 'iuran'"
                        class="text-left p-5 rounded-3xl border transition-all duration-300 flex items-center justify-between group"
                        :class="tabActive === 'iuran' ? 'bg-brand-card border-emerald-400 shadow-xl shadow-emerald-400/10' : 'bg-brand-card/40 border-slate-800 hover:border-slate-700'">
                        <div class="flex items-center gap-4">
                            <span class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-sm"
                                :class="tabActive === 'iuran' ? 'bg-emerald-400 text-slate-950 font-black' : 'bg-slate-800 text-slate-400'">
                                03
                            </span>
                            <div>
                                <h4 class="font-extrabold text-base text-white">Kas &amp; Iuran Bulanan</h4>
                                <p class="text-xs text-slate-400 mt-0.5">Rekapitulasi transparan kas RT</p>
                            </div>
                        </div>
                        <span class="text-lg transition transform group-hover:translate-x-1"
                            :class="tabActive === 'iuran' ? 'text-emerald-400 font-bold' : 'text-slate-600'">&rarr;</span>
                    </button>

                    <button @click="tabActive = 'warga'"
                        class="text-left p-5 rounded-3xl border transition-all duration-300 flex items-center justify-between group"
                        :class="tabActive === 'warga' ? 'bg-brand-card border-brand-pink shadow-xl shadow-brand-pink/10' : 'bg-brand-card/40 border-slate-800 hover:border-slate-700'">
                        <div class="flex items-center gap-4">
                            <span class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-sm"
                                :class="tabActive === 'warga' ? 'bg-brand-pink text-white' : 'bg-slate-800 text-slate-400'">
                                04
                            </span>
                            <div>
                                <h4 class="font-extrabold text-base text-white">Manajemen Database Kependudukan</h4>
                                <p class="text-xs text-slate-400 mt-0.5">Validasi NIK terenkripsi & aman</p>
                            </div>
                        </div>
                        <span class="text-lg transition transform group-hover:translate-x-1"
                            :class="tabActive === 'warga' ? 'text-brand-pink font-bold' : 'text-slate-600'">&rarr;</span>
                    </button>

                </div>

                <!-- Right Column: Interactive Detail Card Display -->
                <div class="lg:col-span-7 bg-brand-card rounded-5xl border border-slate-800 p-8 sm:p-12 relative overflow-hidden flex flex-col justify-between">
                    
                    <!-- Glow behind -->
                    <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-brand-pink/15 rounded-full blur-3xl pointer-events-none"></div>

                    <!-- Tab 1: Surat -->
                    <div x-show="tabActive === 'surat'" x-transition class="space-y-6">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-pink/20 text-brand-pink font-extrabold text-xs">
                            FITUR UTAMA 01
                        </div>
                        <h3 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                            Pengajuan Surat Pengantar Resmi &bull; Cetak Otomatis
                        </h3>
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                            Warga tidak perlu lagi menulis di secarik kertas atau menunggu Ketua RT pulang ke rumah. Cukup pilih jenis keperluan, kirim data, dan surat akan diverifikasi langsung oleh admin RT dengan nomor surat resmi.
                        </p>
                        
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <div class="text-brand-yellow font-extrabold text-lg">4 Jenis</div>
                                <div class="text-xs text-slate-400 mt-1">KTP, SKCK, Domisili, Kelahiran</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <div class="text-emerald-400 font-extrabold text-lg">Direct Print</div>
                                <div class="text-xs text-slate-400 mt-1">Buka halaman cetak tanpa tab berlebih</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Pengaduan -->
                    <div x-show="tabActive === 'pengaduan'" x-transition class="space-y-6">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-yellow/20 text-brand-yellow font-extrabold text-xs">
                            FITUR UTAMA 02
                        </div>
                        <h3 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                            Lapor Kerusakan &amp; Kebersihan dengan Bukti Foto
                        </h3>
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                            Ada lampu jalan mati atau tumpukan sampah liar? Unggah laporan dengan bukti foto langsung dari smartphone. Semua warga dapat memantau status tindak lanjut penanganan: Menunggu, Sedang Dikerjakan, atau Selesai.
                        </p>
                        
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <div class="text-brand-pink font-extrabold text-lg">Lightbox Modal</div>
                                <div class="text-xs text-slate-400 mt-1">Lihat foto bukti bersih tanpa buka tab</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <div class="text-brand-yellow font-extrabold text-lg">Catatan Resmi</div>
                                <div class="text-xs text-slate-400 mt-1">Tanggapan tertulis dari pengurus RT</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: Iuran -->
                    <div x-show="tabActive === 'iuran'" x-transition class="space-y-6">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-400/20 text-emerald-400 font-extrabold text-xs">
                            FITUR UTAMA 03
                        </div>
                        <h3 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                            Transparansi Kas Iuran &amp; Keamanan Finansial Warga
                        </h3>
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                            Tidak ada lagi kecurigaan soal kemana uang iuran kebersihan dan keamanan mengalir. Warga dapat melihat status pembayaran bulan berjalan dan catatan saldo kas RT secara real-time.
                        </p>
                        
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <div class="text-emerald-400 font-extrabold text-lg">Transparan</div>
                                <div class="text-xs text-slate-400 mt-1">Bebas diakses oleh seluruh warga aktif</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <div class="text-brand-yellow font-extrabold text-lg">Verifikasi Cepat</div>
                                <div class="text-xs text-slate-400 mt-1">Bukti transfer diverifikasi satu klik</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 4: Warga -->
                    <div x-show="tabActive === 'warga'" x-transition class="space-y-6">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-pink/20 text-brand-pink font-extrabold text-xs">
                            FITUR UTAMA 04
                        </div>
                        <h3 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                            Pendataan Kependudukan Akurat RT 05 / RW 02
                        </h3>
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                            Pengurus RT memiliki basis data digital terpadu yang memuat data NIK, alamat rumah, dan nomor kontak aktif. Mudah dicari dengan sistem filter pintar dan siap diexport kapan saja dibutuhkan kelurahan.
                        </p>
                        
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <div class="text-brand-pink font-extrabold text-lg">16 Digit NIK</div>
                                <div class="text-xs text-slate-400 mt-1">Verifikasi ketat hanya warga lingkungan</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/5">
                                <div class="text-brand-yellow font-extrabold text-lg">Aman & Terenkripsi</div>
                                <div class="text-xs text-slate-400 mt-1">Privasi data keluarga terlindungi penuh</div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Action Bar inside Card -->
                    <div class="mt-8 pt-6 border-t border-slate-800/80 flex items-center justify-between">
                        <span class="text-xs text-slate-400">Siap mencoba fitur ini?</span>
                        <a href="{{ route('register') }}"
                            class="px-5 py-2.5 rounded-full bg-white hover:bg-slate-200 text-slate-950 font-extrabold text-xs transition shadow-md flex items-center gap-1.5">
                            <span>Mulai Sekarang</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>


    <!-- ======================================================== -->
    <!-- ALUR KERJA (CARA PAKAI - 3 LANGKAH SIMPLE)              -->
    <!-- ======================================================== -->
    <section id="alur" class="py-16 sm:py-24 px-4 sm:px-6 bg-slate-900/30 border-y border-white/5">
        <div class="max-w-6xl mx-auto">
            
            <div class="text-center max-w-2xl mx-auto mb-16">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-yellow/15 border border-brand-yellow/30 text-brand-yellow text-xs font-extrabold uppercase tracking-wider mb-3">
                    Alur Praktis
                </div>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                    Hanya 3 Langkah Mudah
                </h2>
                <p class="text-slate-400 text-sm mt-3">
                    Sistem dirancang sesederhana mungkin agar dapat digunakan oleh seluruh kalangan warga tanpa kebingungan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Step 1 -->
                <div class="bg-brand-card rounded-4xl p-8 border border-slate-800 relative group hover:border-brand-pink/50 transition duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-brand-pink/15 text-brand-pink flex items-center justify-center font-black text-xl mb-6 group-hover:scale-110 transition">
                        01
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Registrasi dengan NIK</h3>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Masukkan data diri seperti NIK, nomor telepon WhatsApp, dan alamat domisili. Tunggu verifikasi kilat dari ketua RT.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="bg-brand-card rounded-4xl p-8 border border-slate-800 relative group hover:border-brand-yellow/50 transition duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-brand-yellow/15 text-brand-yellow flex items-center justify-center font-black text-xl mb-6 group-hover:scale-110 transition">
                        02
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Pilih Layanan &amp; Isi Keperluan</h3>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Pilih jenis surat pengantar atau form pengaduan. Tulis maksud keperluan dengan jelas lalu kirim pengajuan.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="bg-brand-card rounded-4xl p-8 border border-slate-800 relative group hover:border-emerald-400/50 transition duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-400/15 text-emerald-400 flex items-center justify-center font-black text-xl mb-6 group-hover:scale-110 transition">
                        03
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Selesai &bull; Cetak Dokumen</h3>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Setelah disetujui pengurus RT, surat langsung memiliki nomor resmi dan stempel digital yang sah siap dicetak ke printer.
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- ======================================================== -->
    <!-- FAQ SECTION                                             -->
    <!-- ======================================================== -->
    <section id="faq" class="py-16 sm:py-24 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto">
            
            <div class="text-center mb-12">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 text-slate-300 text-xs font-extrabold uppercase tracking-wider mb-3">
                    Pertanyaan Umum
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Sering Ditanyakan Warga
                </h2>
            </div>

            <div class="space-y-4" x-data="{ activeAccordion: 1 }">
                
                <div class="bg-brand-card rounded-3xl border border-slate-800 overflow-hidden">
                    <button @click="activeAccordion = (activeAccordion === 1 ? null : 1)" class="w-full p-6 text-left flex items-center justify-between font-bold text-base text-white">
                        <span>Apakah surat pengantar digital ini sah untuk keperluan kelurahan?</span>
                        <span class="text-brand-pink font-extrabold" x-text="activeAccordion === 1 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeAccordion === 1" x-cloak class="px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Ya, surat pengantar yang diterbitkan memuat nomor urut surat resmi kelurahan mandiri, stempel digital RT 05, dan tanda tangan ketua RT sehingga memiliki validitas resmi untuk dilampirkan ke kantor Kelurahan Kebayoran.
                    </div>
                </div>

                <div class="bg-brand-card rounded-3xl border border-slate-800 overflow-hidden">
                    <button @click="activeAccordion = (activeAccordion === 2 ? null : 2)" class="w-full p-6 text-left flex items-center justify-between font-bold text-base text-white">
                        <span>Berapa lama waktu persetujuan surat pengantar?</span>
                        <span class="text-brand-pink font-extrabold" x-text="activeAccordion === 2 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeAccordion === 2" x-cloak class="px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Pengurus RT menerima notifikasi langsung di dashboard admin segera setelah Anda mengajukan. Dalam hitungan jam, permohonan dapat langsung ditandatangani dan siap cetak.
                    </div>
                </div>

                <div class="bg-brand-card rounded-3xl border border-slate-800 overflow-hidden">
                    <button @click="activeAccordion = (activeAccordion === 3 ? null : 3)" class="w-full p-6 text-left flex items-center justify-between font-bold text-base text-white">
                        <span>Bagaimana jika warga belum terverifikasi akunnya?</span>
                        <span class="text-brand-pink font-extrabold" x-text="activeAccordion === 3 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeAccordion === 3" x-cloak class="px-6 pb-6 text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Setelah mendaftar, pengurus RT akan memeriksa kesesuaian NIK dan alamat rumah di database warga. Anda juga dapat menghubungi sekretariat RT jika membutuhkan verifikasi segera untuk keperluan darurat.
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- ======================================================== -->
    <!-- CALL TO ACTION (BOTTOM HERO CARD)                       -->
    <!-- ======================================================== -->
    <section class="py-12 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto">
            <div class="relative bg-gradient-to-r from-brand-pink via-rose-500 to-brand-yellow rounded-5xl sm:rounded-6xl p-8 sm:p-14 text-center overflow-hidden shadow-2xl">
                
                <!-- Ambient circles -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/20 rounded-full blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-slate-950/20 rounded-full blur-2xl"></div>

                <div class="relative z-10 max-w-2xl mx-auto">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-slate-950 text-brand-yellow text-xs font-extrabold uppercase tracking-widest mb-6">
                        Mari Bergabung Bersama Kami
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-black text-slate-950 tracking-tight leading-tight mb-4">
                        Wujudkan Lingkungan RT 05 yang Modern, Rukun &amp; Tertib
                    </h2>
                    <p class="text-slate-950/80 font-medium text-sm sm:text-base mb-8">
                        Daftarkan diri Anda hari ini dan rasakan kemudahan mengurus keperluan RT tanpa antri.
                    </p>

                    <div class="flex flex-wrap items-center justify-center gap-4">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}"
                                class="px-8 py-4 rounded-full bg-slate-950 hover:bg-slate-900 text-white font-extrabold text-sm sm:text-base transition shadow-xl">
                                Buka Dashboard Saya &rarr;
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                                class="px-8 py-4 rounded-full bg-slate-950 hover:bg-slate-900 text-white font-extrabold text-sm sm:text-base transition shadow-xl">
                                Buat Akun Warga Sekarang &rarr;
                            </a>
                            <a href="{{ route('login') }}"
                                class="px-7 py-4 rounded-full bg-white/80 hover:bg-white text-slate-950 font-bold text-sm sm:text-base transition">
                                Sudah Punya Akun? Masuk
                            </a>
                        @endauth
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- FOOTER                                                   -->
    <!-- ======================================================== -->
    <footer class="pt-12 pb-16 px-4 sm:px-6 border-t border-slate-800/80 text-slate-400 text-xs">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-brand-pink text-white flex items-center justify-center font-black text-xs">
                    S
                </div>
                <div>
                    <div class="font-extrabold text-white text-sm">SIRA Digital System</div>
                    <div class="text-[11px] text-slate-500">RT 05 / RW 02 Kelurahan Mandiri, Kebayoran</div>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <a href="{{ route('login') }}" class="hover:text-white transition">Masuk Pengurus</a>
                <a href="{{ route('register') }}" class="hover:text-white transition">Registrasi Warga</a>
                <a href="#fitur" class="hover:text-white transition">Layanan Surat</a>
            </div>

            <div class="text-slate-500 text-center md:text-right">
                &copy; {{ date('Y') }} SIRA RT 05. Dibuat untuk warga dengan ❤️ &bull; v1.2
            </div>

        </div>
    </footer>

</body>
</html>