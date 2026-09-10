<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIRA - Sistem Informasi RT/RW' }}</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- PURE ROBUST STYLES (Dijamin kontras tinggi & serasi landing page 100%) -->
    <style>
        [x-cloak] { display: none !important; }
        
        body {
            background-color: #080b11 !important;
            color: #f1f5f9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            margin: 0;
            padding: 0;
        }

        /* Sidebar & Card Surfaces */
        .sira-sidebar {
            background-color: #0d121c !important;
            border-color: #1d2638 !important;
        }
        .sira-card {
            background-color: #111724 !important;
            border-color: #1d2638 !important;
        }
        .sira-card-hover:hover {
            background-color: #151d2e !important;
            border-color: #2b3852 !important;
        }
        .sira-border {
            border-color: #1d2638 !important;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #26334d; border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: #3b4d70; }

        /* Brand Text Gradient */
        .brand-gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #facc15 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-gradient-btn {
            background: linear-gradient(135deg, #ec4899 0%, #facc15 100%) !important;
            color: #090d16 !important;
            font-weight: 800 !important;
        }
        .brand-gradient-btn:hover {
            filter: brightness(1.1);
        }
    </style>
</head>
<body class="h-full flex overflow-hidden selection:bg-pink-500 selection:text-white" x-data="{ sidebarOpen: false }">

    <!-- Ambient Glow Background Blobs (Sesuai Landing Page & Gambar 5) -->
    <div style="position: fixed; top: 0; left: 260px; width: 450px; height: 450px; background: rgba(236,72,153,0.08); border-radius: 9999px; filter: blur(140px); pointer-events: none; z-index: 0;"></div>
    <div style="position: fixed; bottom: 0; right: 0; width: 450px; height: 450px; background: rgba(250,204,21,0.06); border-radius: 9999px; filter: blur(150px); pointer-events: none; z-index: 0;"></div>

    <!-- ======================================================== -->
    <!-- VERTICAL LEFT SIDEBAR TETAP (SEPERTI GAMBAR 5 QUANTIX)   -->
    <!-- ======================================================== -->
    
    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/80 backdrop-blur-sm lg:hidden"></div>

    <!-- Sidebar Element -->
    <aside class="sira-sidebar fixed inset-y-0 left-0 z-50 w-72 border-r flex flex-col justify-between transition-transform duration-300 lg:static lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <div class="p-6 flex flex-col h-full overflow-y-auto">
            
            <!-- Brand Logo Header (Ala Quantix AI Gambar 5) -->
            <a href="/" class="flex items-center gap-3.5 mb-8 group">
                <div class="w-11 h-11 rounded-2xl p-0.5 shadow-lg shadow-pink-500/25 transition-transform duration-300 group-hover:scale-105"
                     style="background: linear-gradient(135deg, #ec4899, #facc15);">
                    <div class="w-full h-full rounded-[14px] flex items-center justify-center font-black text-xl"
                         style="background-color: #0d121c; color: #facc15;">
                        S
                    </div>
                </div>
                <div>
                    <span class="text-xl font-black brand-gradient-text tracking-tight block leading-none">SIRA RT 05</span>
                    <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-widest flex items-center gap-1.5 mt-1">
                        Sistem Digital Warga
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block animate-pulse"></span>
                    </span>
                </div>
            </a>

            <!-- User Welcome Widget in Sidebar (Ala Gambar 5 "Welcome Back, Jason") -->
            <div class="mb-7 p-4 rounded-2xl border sira-border" style="background-color: #121824;">
                <div class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 mb-1">
                    Logged in as:
                </div>
                <div class="font-extrabold text-white text-sm truncate">
                    {{ auth()->user()->name }}
                </div>
                <div class="mt-2 flex items-center gap-1.5">
                    @if(auth()->user()->isAdmin())
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-pink-500/20 text-pink-300 border border-pink-500/30">
                            Pengurus RT (Admin)
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                            Warga RT 05
                        </span>
                    @endif
                </div>
            </div>

            <!-- Navigation Links Section -->
            <div class="space-y-6 flex-1">
                <div>
                    <div class="px-3 mb-2.5 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">
                        Menu Layanan
                    </div>

                    <nav class="space-y-1.5">
                        @if(auth()->user()->isAdmin())
                            <!-- Admin Navigation Links -->
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                <span>Overview Dashboard</span>
                            </a>

                            <a href="{{ route('admin.warga') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('admin.warga*') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>Data Warga RT</span>
                            </a>

                            <a href="{{ route('admin.letters') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('admin.letters*') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Surat Pengantar</span>
                            </a>

                            <a href="{{ route('admin.complaints') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('admin.complaints*') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                <span>Pengaduan Warga</span>
                            </a>

                            <a href="{{ route('admin.dues') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('admin.dues*') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Kas &amp; Iuran RT</span>
                            </a>
                        @else
                            <!-- Warga Navigation Links -->
                            <a href="{{ route('warga.dashboard') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('warga.dashboard') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span>Dashboard Warga</span>
                            </a>

                            <a href="{{ route('warga.letters') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('warga.letters*') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Pengajuan Surat</span>
                            </a>

                            <a href="{{ route('warga.complaints') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('warga.complaints*') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                <span>Lapor Pengaduan</span>
                            </a>

                            <a href="{{ route('warga.dues') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs font-extrabold transition-all duration-200 {{ request()->routeIs('warga.dues*') ? 'brand-gradient-btn shadow-lg shadow-pink-500/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Iuran Bulanan</span>
                            </a>
                        @endif
                    </nav>
                </div>
            </div>

            <!-- Bottom Logout Action -->
            <div class="pt-4 border-t sira-border">
                <form id="legacy-sidebar-logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl bg-white/5 hover:bg-rose-500/20 text-slate-300 hover:text-rose-300 border sira-border transition duration-200 text-xs font-bold cursor-pointer">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar dari Sistem</span>
                        </span>
                    </button>
                </form>
            </div>

        </div>
    </aside>

    <!-- ======================================================== -->
    <!-- MAIN CONTENT VIEW WITH TOPBAR (SEPERTI GAMBAR 5 QUANTIX) -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden relative z-10">
        
        <!-- Minimalist Topbar ala Gambar 5 -->
        <header class="h-16 px-6 sm:px-8 border-b sira-border flex items-center justify-between shrink-0" style="background-color: rgba(8, 11, 17, 0.9);">
            
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border sira-border text-slate-300" style="background-color: #121824;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <!-- Breadcrumb Path -->
                <div class="flex items-center gap-2 text-xs font-bold text-slate-400">
                    <span class="text-slate-500">SIRA</span>
                    <span class="text-slate-700">/</span>
                    <span class="text-white">{{ $title ?? 'Dashboard' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold border"
                     style="background-color: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.25); color: #34d399;">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Sistem RT 05 Online</span>
                </div>
                <div class="text-xs text-slate-400 font-medium hidden sm:block">
                    {{ date('d F Y') }}
                </div>
            </div>
        </header>

        <!-- Main Body Scrollable Container -->
        <main class="flex-1 overflow-y-auto p-6 sm:p-8 lg:p-10">
            
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-3xl flex items-center justify-between shadow-lg"
                     style="background-color: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #a7f3d0;">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 font-bold">✓</span>
                        <span class="text-xs sm:text-sm font-bold text-white">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-emerald-400 hover:text-emerald-200">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 rounded-3xl flex items-center justify-between shadow-lg"
                     style="background-color: rgba(244, 63, 94, 0.15); border: 1px solid rgba(244, 63, 94, 0.3); color: #fecdd3;">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl bg-rose-500/20 flex items-center justify-center text-rose-400 font-bold">✕</span>
                        <span class="text-xs sm:text-sm font-bold text-white">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-rose-400 hover:text-rose-200">✕</button>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

</body>
</html>
