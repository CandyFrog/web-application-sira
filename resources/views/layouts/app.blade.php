<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIRA - Layanan RT 05 / RW 02' }}</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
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
    <style>
        [x-cloak] { display: none !important; }
        .glass-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-slate-50 font-sans min-h-screen text-slate-800 flex flex-col justify-between antialiased selection:bg-pink-200 selection:text-pink-900" x-data="{ mobileOpen: false }">

    <!-- Top Accent Bar -->
    <div class="h-1.5 bg-gradient-to-r from-pink-500 via-amber-400 to-pink-500 w-full"></div>

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-40 glass-header border-b border-slate-200/60 shadow-sm transition-all duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Brand Logo -->
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-pink-500 to-amber-400 p-0.5 shadow-md group-hover:scale-105 transition-all duration-300">
                    <div class="w-full h-full bg-white rounded-[14px] flex items-center justify-center font-extrabold text-pink-600 text-xl tracking-tight">
                        S
                    </div>
                </div>
                <div>
                    <span class="text-xl font-bold bg-gradient-to-r from-pink-600 to-amber-600 bg-clip-text text-transparent block">SIRA</span>
                    <span class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">RT 05 / RW 02</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center gap-1 bg-slate-100/70 p-1.5 rounded-2xl border border-slate-200/50">
                @if(auth()->user()->isAdmin())
                    <!-- Admin Menu -->
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.warga') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.warga*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                        Data Warga
                    </a>
                    <a href="{{ route('admin.letters') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.letters*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                        Surat Pengantar
                    </a>
                    <a href="{{ route('admin.complaints') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.complaints*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                        Pengaduan
                    </a>
                    <a href="{{ route('admin.dues') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.dues*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                        Kas Iuran
                    </a>
                @else
                    <!-- Warga Menu -->
                    @if(auth()->user()->is_verified)
                        <a href="{{ route('warga.dashboard') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('warga.dashboard') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('warga.letters') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('warga.letters*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                            Pengajuan Surat
                        </a>
                        <a href="{{ route('warga.complaints') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('warga.complaints*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                            Lapor Pengaduan
                        </a>
                        <a href="{{ route('warga.dues') }}" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('warga.dues*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600 hover:text-pink-600' }}">
                            Iuran Saya
                        </a>
                    @else
                        <span class="px-4 py-2 text-sm font-semibold text-amber-700 bg-amber-100 rounded-xl border border-amber-200">
                            Status: Menunggu Verifikasi
                        </span>
                    @endif
                @endif
            </nav>

            <!-- User Info & Logout Button -->
            <div class="hidden md:flex items-center gap-3">
                <div class="text-right">
                    <div class="text-xs font-bold text-slate-800">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] font-medium flex items-center justify-end gap-1">
                        @if(auth()->user()->isAdmin())
                            <span class="px-2 py-0.5 rounded-md bg-pink-100 text-pink-700 font-bold">Pengurus RT</span>
                        @else
                            <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-bold">Warga</span>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar dari Sistem" class="p-2.5 rounded-xl bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-500 transition-all duration-200 border border-slate-200/60">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileOpen = !mobileOpen" class="p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Nav Drawer -->
        <div x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="md:hidden bg-white border-b border-slate-200 px-4 py-4 space-y-2">
            <div class="pb-3 mb-2 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <div class="font-bold text-slate-800 text-sm">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-slate-400">{{ auth()->user()->email }}</div>
                </div>
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ auth()->user()->isAdmin() ? 'bg-pink-100 text-pink-700' : 'bg-amber-100 text-amber-800' }}">
                    {{ auth()->user()->isAdmin() ? 'Pengurus RT' : 'Warga' }}
                </span>
            </div>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Dashboard</a>
                <a href="{{ route('admin.warga') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.warga*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Data Warga</a>
                <a href="{{ route('admin.letters') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.letters*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Surat Pengantar</a>
                <a href="{{ route('admin.complaints') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.complaints*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Pengaduan Warga</a>
                <a href="{{ route('admin.dues') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dues*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Kas Iuran Bulanan</a>
            @else
                @if(auth()->user()->is_verified)
                    <a href="{{ route('warga.dashboard') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.dashboard') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Dashboard</a>
                    <a href="{{ route('warga.letters') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.letters*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Pengajuan Surat</a>
                    <a href="{{ route('warga.complaints') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.complaints*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Lapor Pengaduan</a>
                    <a href="{{ route('warga.dues') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.dues*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600' }}">Iuran Saya</a>
                @endif
            @endif

            <form method="POST" action="{{ route('logout') }}" class="pt-2">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-sm font-semibold text-rose-600 bg-rose-50">
                    Keluar / Logout
                </button>
            </form>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Flash Toast Banners -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center text-rose-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-rose-500 hover:text-rose-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500 font-medium">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                <span>SIRA System v1.0 &bull; RT 05 / RW 02 Kelurahan Mandiri</span>
            </div>
            <div>
                Layanan Digital Transparan, Mudah & Terorganisir.
            </div>
        </div>
    </footer>

</body>
</html>
