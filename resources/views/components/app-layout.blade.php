<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIRA - Layanan RT 05 / RW 02' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        pinkblush: { 50:'#fdf2f8',100:'#fce7f3',200:'#fbcfe8',300:'#f9a8d4',400:'#f472b6',500:'#ec4899',600:'#db2777' },
                        butter: { 50:'#fefce8',100:'#fef9c3',200:'#fef08a',300:'#fde047',400:'#facc15',500:'#eab308' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .glass-header { background: rgba(255,255,255,0.88); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slidedown { animation: slideDown 0.2s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fadein { animation: fadeIn 0.3s ease-out forwards; }
        .nav-pill { transition: all 0.18s cubic-bezier(.4,0,.2,1); }
        .nav-pill:hover { background: white; color: #db2777; box-shadow: 0 1px 4px 0 rgba(236,72,153,0.10); }
    </style>
</head>
<body class="bg-slate-50 font-sans min-h-screen text-slate-800 antialiased selection:bg-pink-200 selection:text-pink-900" x-data="{ mobileOpen: false }">

    <!-- Top Gradient Accent Bar -->
    <div class="h-1.5 bg-gradient-to-r from-pink-500 via-amber-400 to-pink-500 w-full"></div>

    <!-- Sticky Header -->
    <header class="sticky top-0 z-40 glass-header border-b border-slate-200/70 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">
            
            <!-- Brand -->
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}" class="flex items-center gap-3 group shrink-0">
                <div class="w-10 h-10 rounded-[14px] bg-gradient-to-tr from-pink-500 to-amber-400 p-0.5 shadow group-hover:scale-105 transition-all duration-300">
                    <div class="w-full h-full bg-white rounded-xl flex items-center justify-center font-extrabold text-pink-600 text-lg">S</div>
                </div>
                <div class="hidden sm:block">
                    <span class="text-lg font-extrabold bg-gradient-to-r from-pink-600 to-amber-500 bg-clip-text text-transparent block leading-tight">SIRA</span>
                    <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider leading-none">RT 05 / RW 02</span>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-0.5 bg-slate-100/80 px-1.5 py-1.5 rounded-2xl border border-slate-200/60 flex-1 max-w-2xl justify-center">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-pill px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.warga') }}" class="nav-pill px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('admin.warga*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">
                        Data Warga
                    </a>
                    <a href="{{ route('admin.letters') }}" class="nav-pill relative px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('admin.letters*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">
                        Surat Pengantar
                        @php $pendingLetterCount = \App\Models\LetterRequest::where('status','pending')->count(); @endphp
                        @if($pendingLetterCount > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-pink-500 text-white text-[9px] font-extrabold rounded-full flex items-center justify-center">{{ $pendingLetterCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.complaints') }}" class="nav-pill relative px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('admin.complaints*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">
                        Pengaduan
                        @php $pendingComplaintCount = \App\Models\Complaint::whereIn('status',['pending','process'])->count(); @endphp
                        @if($pendingComplaintCount > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-amber-400 text-amber-950 text-[9px] font-extrabold rounded-full flex items-center justify-center">{{ $pendingComplaintCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.dues') }}" class="nav-pill px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('admin.dues*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">
                        Kas Iuran
                    </a>
                @else
                    @if(auth()->user()->is_verified)
                        <a href="{{ route('warga.dashboard') }}" class="nav-pill px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('warga.dashboard') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">Dashboard</a>
                        <a href="{{ route('warga.letters') }}" class="nav-pill px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('warga.letters*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">Ajukan Surat</a>
                        <a href="{{ route('warga.complaints') }}" class="nav-pill px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('warga.complaints*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">Lapor Pengaduan</a>
                        <a href="{{ route('warga.dues') }}" class="nav-pill px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('warga.dues*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">Iuran Saya</a>
                        <a href="{{ route('warga.profile') }}" class="nav-pill px-3.5 py-2 rounded-xl text-[13px] font-semibold {{ request()->routeIs('warga.profile*') ? 'bg-white text-pink-600 shadow-sm' : 'text-slate-600' }}">Profil Saya</a>
                    @else
                        <span class="px-4 py-2 text-xs font-bold text-amber-800 bg-amber-100 rounded-xl border border-amber-200">⏳ Menunggu Verifikasi RT</span>
                    @endif
                @endif
            </nav>

            <!-- User Dropdown -->
            <div class="hidden md:block" x-data="{ userOpen: false }">
                <button @click="userOpen = !userOpen" class="flex items-center gap-2.5 p-1.5 rounded-2xl hover:bg-slate-100 transition-all duration-200 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-pink-500 to-amber-400 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="text-left pr-1">
                        <div class="text-xs font-bold text-slate-800 max-w-[100px] truncate">{{ explode(' ', auth()->user()->name)[0] }}</div>
                        <div class="text-[10px] font-semibold {{ auth()->user()->isAdmin() ? 'text-pink-600' : 'text-amber-700' }}">{{ auth()->user()->isAdmin() ? 'Pengurus RT' : 'Warga' }}</div>
                    </div>
                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-slate-600 transition" :class="{ 'rotate-180': userOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                
                <div x-show="userOpen" x-cloak @click.outside="userOpen = false"
                    x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95 translate-y-1" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    class="absolute right-4 top-[74px] w-64 bg-white rounded-2xl shadow-xl border border-slate-200/80 p-2 z-50">
                    
                    <!-- User Info Header -->
                    <div class="px-3 py-3 mb-1 border-b border-slate-100">
                        <div class="font-bold text-slate-800 text-sm truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                        <div class="text-[10px] font-mono text-pink-500 mt-0.5">NIK: {{ auth()->user()->nik }}</div>
                    </div>
                    
                    @if(!auth()->user()->isAdmin() && auth()->user()->is_verified)
                        <a href="{{ route('warga.profile') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-pink-50 hover:text-pink-700 transition-all font-medium group">
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil & Data Kependudukan
                        </a>
                    @endif

                    <div class="border-t border-slate-100 mt-1 pt-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm text-rose-600 hover:bg-rose-50 transition-all font-semibold group">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Keluar / Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile Hamburger -->
            <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileOpen" x-cloak
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
            class="md:hidden bg-white border-b border-slate-200 shadow-lg animate-slidedown">
            <div class="px-4 py-4 space-y-1">
                <!-- User Banner -->
                <div class="flex items-center gap-3 p-3 mb-3 bg-gradient-to-r from-pink-50 to-amber-50 rounded-2xl border border-pink-100">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-pink-500 to-amber-400 text-white font-extrabold flex items-center justify-center text-sm shadow">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-bold text-slate-800 text-sm">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] font-mono text-pink-500">{{ auth()->user()->nik }}</div>
                    </div>
                    <span class="ml-auto px-2 py-0.5 text-[10px] font-extrabold rounded-full {{ auth()->user()->isAdmin() ? 'bg-pink-100 text-pink-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ auth()->user()->isAdmin() ? 'Admin RT' : 'Warga' }}
                    </span>
                </div>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">📊 Dashboard</a>
                    <a href="{{ route('admin.warga') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.warga*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">👥 Data Warga</a>
                    <a href="{{ route('admin.letters') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.letters*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">✉️ Surat Pengantar</a>
                    <a href="{{ route('admin.complaints') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.complaints*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">📢 Pengaduan Warga</a>
                    <a href="{{ route('admin.dues') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dues*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">💰 Kas Iuran</a>
                @else
                    @if(auth()->user()->is_verified)
                        <a href="{{ route('warga.dashboard') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.dashboard') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">🏠 Dashboard</a>
                        <a href="{{ route('warga.letters') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.letters*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">📄 Ajukan Surat</a>
                        <a href="{{ route('warga.complaints') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.complaints*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">📢 Lapor Pengaduan</a>
                        <a href="{{ route('warga.dues') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.dues*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">💳 Iuran Saya</a>
                        <a href="{{ route('warga.profile') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('warga.profile*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">👤 Profil Saya</a>
                    @endif
                @endif

                <div class="pt-2 border-t border-slate-100 mt-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100">
                            🚪 Keluar / Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fadein">

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500 flex items-center justify-center text-white shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 p-1 rounded-lg hover:bg-emerald-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-500 flex items-center justify-center text-white shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-rose-500 hover:text-rose-700 p-1 rounded-lg hover:bg-rose-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 shadow-sm">
                <div class="flex items-center gap-2 mb-2 font-bold text-sm">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Ada kesalahan pada input:
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-5 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400 font-medium">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse inline-block"></span>
                <span><strong class="text-slate-600">SIRA</strong> v1.0 &bull; RT 05 / RW 02 Kelurahan Mandiri</span>
            </div>
            <div class="flex items-center gap-4">
                <span>Layanan Digital Warga yang Transparan & Terorganisir</span>
            </div>
        </div>
    </footer>

</body>
</html>
