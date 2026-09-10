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
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        * { box-sizing: border-box; }

        body {
            background-color: #0c0f17 !important;
            color: #f1f5f9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            margin: 0; padding: 0;
        }

        /* ─── Dot-grid pattern ─── */
        .bg-dot-grid {
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        /* ─── Sidebar ─── */
        .sira-sidebar {
            background-color: #0d121c !important;
            border-right: 1px solid #1a2235 !important;
        }

        /* ─── Card surfaces ─── */
        .sira-card {
            background-color: #111827 !important;
            border: 1px solid #1a2235 !important;
        }
        .sira-card-hover:hover {
            background-color: #141e32 !important;
            border-color: #243046 !important;
        }
        .sira-border { border-color: #1a2235 !important; }

        /* ─── Inputs ─── */
        .sira-input {
            background-color: #161d2e !important;
            border: 1.5px solid #1a2235 !important;
            color: #ffffff !important;
        }
        .sira-input::placeholder { color: #4b5778 !important; }
        .sira-input:focus {
            border-color: #ec4899 !important;
            box-shadow: 0 0 0 3px rgba(236,72,153,0.18) !important;
            outline: none !important;
        }

        /* ─── Gradient helpers ─── */
        .brand-gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #facc15 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .brand-gradient-btn {
            background: linear-gradient(135deg, #ec4899 0%, #facc15 100%) !important;
            color: #0c0f17 !important;
            font-weight: 900 !important;
            transition: filter 0.2s, transform 0.15s;
        }
        .brand-gradient-btn:hover { filter: brightness(1.12); transform: translateY(-1px); }

        /* ─── Compat aliases (used in some page views) ─── */
        .brand-pink  { color: #ec4899; }
        .brand-yellow { color: #facc15; }
        .bg-brand-pink    { background-color: #ec4899; }
        .bg-brand-yellow  { background-color: #facc15; }
        .text-brand-pink  { color: #ec4899; }
        .text-brand-yellow { color: #facc15; }
        .bg-app-card     { background-color: #111827; }
        .bg-app-cardHover:hover { background-color: #141e32; }
        .border-app-border { border-color: #1a2235; }

        /* ─── Nav items ─── */
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px; border-radius: 14px;
            font-size: 12px; font-weight: 700;
            transition: all 0.18s;
            color: #94a3b8;
        }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: #f1f5f9; }
        .nav-item.active {
            background: linear-gradient(135deg, #ec4899, #facc15) !important;
            color: #0c0f17 !important;
            box-shadow: 0 4px 20px rgba(236,72,153,0.25);
        }

        /* ─── Topbar ─── */
        .sira-topbar {
            background-color: rgba(13, 18, 28, 0.95) !important;
            border-bottom: 1px solid #1a2235 !important;
            backdrop-filter: blur(12px);
        }

        /* ─── Scrollbar ─── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #243046; border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: #344d70; }

        /* ─── Animations ─── */
        @keyframes fadeSlideIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeSlideIn 0.28s ease-out forwards; }

        @keyframes slideDown { from { opacity: 0; transform: translateY(-6px) scaleY(0.95); } to { opacity: 1; transform: translateY(0) scaleY(1); } }
        .animate-slidedown { animation: slideDown 0.2s ease-out forwards; }

        /* Select / option dark fix */
        select option { background-color: #161d2e; color: #f1f5f9; }
    </style>
</head>
<body class="bg-dot-grid h-screen flex overflow-hidden" x-data="{ sidebarOpen: false }">

    <!-- Ambient Glow Blobs -->
    <div style="position:fixed;top:0;left:270px;width:400px;height:400px;background:rgba(236,72,153,0.07);border-radius:9999px;filter:blur(140px);pointer-events:none;z-index:0;"></div>
    <div style="position:fixed;bottom:0;right:0;width:400px;height:400px;background:rgba(250,204,21,0.05);border-radius:9999px;filter:blur(150px);pointer-events:none;z-index:0;"></div>

    <!-- ═══════════════════════════════════════ -->
    <!-- SIDEBAR                                  -->
    <!-- ═══════════════════════════════════════ -->

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm lg:hidden"></div>

    <!-- Sidebar -->
    <aside class="sira-sidebar fixed inset-y-0 left-0 z-50 w-64 flex flex-col transition-transform duration-300 lg:static lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        <div class="flex flex-col h-full overflow-y-auto p-5">

            <!-- Brand Logo -->
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}"
               class="flex items-center gap-3 mb-7 group">
                <div class="w-10 h-10 rounded-2xl p-0.5 flex-shrink-0 transition-transform duration-300 group-hover:scale-105"
                     style="background: linear-gradient(135deg, #ec4899, #facc15); box-shadow: 0 4px 18px rgba(236,72,153,0.35);">
                    <div class="w-full h-full rounded-[13px] flex items-center justify-center font-black text-lg"
                         style="background-color: #0d121c; color: #facc15;">S</div>
                </div>
                <div>
                    <span class="text-base font-black brand-gradient-text leading-none block">SIRA RT 05</span>
                    <span class="flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-widest mt-0.5" style="color:#4b5778;">
                        Sistem Digital Warga
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block animate-pulse"></span>
                    </span>
                </div>
            </a>

            <!-- User Widget -->
            <div class="mb-5 p-3.5 rounded-2xl" style="background-color:#0f1625; border: 1px solid #1a2235;">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex-shrink-0 flex items-center justify-center font-black text-sm"
                         style="background: linear-gradient(135deg, #ec4899, #facc15); color: #0c0f17;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-extrabold text-white text-xs truncate">{{ auth()->user()->name }}</div>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider mt-0.5 inline-block"
                              style="{{ auth()->user()->isAdmin() ? 'background:rgba(236,72,153,0.15);color:#f472b6;border:1px solid rgba(236,72,153,0.3);' : 'background:rgba(250,204,21,0.12);color:#facc15;border:1px solid rgba(250,204,21,0.3);' }}">
                            {{ auth()->user()->isAdmin() ? 'Pengurus RT' : 'Warga' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Nav Label -->
            <div class="px-2 mb-2 text-[9px] font-extrabold uppercase tracking-widest" style="color:#334155;">Menu Layanan</div>

            <!-- Navigation -->
            <nav class="space-y-1 flex-1">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Overview Dashboard</span>
                    </a>
                    <a href="{{ route('admin.warga') }}"
                       class="nav-item {{ request()->routeIs('admin.warga*') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span>Data Warga RT</span>
                    </a>
                    <a href="{{ route('admin.letters') }}"
                       class="nav-item relative {{ request()->routeIs('admin.letters*') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span class="flex-1">Surat Pengantar</span>
                        @php $pendingLetterCount = \App\Models\LetterRequest::where('status','pending')->count(); @endphp
                        @if($pendingLetterCount > 0)
                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-black" style="background:rgba(236,72,153,0.2);color:#f472b6;">{{ $pendingLetterCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.complaints') }}"
                       class="nav-item relative {{ request()->routeIs('admin.complaints*') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        <span class="flex-1">Pengaduan Warga</span>
                        @php $pendingComplaintCount = \App\Models\Complaint::whereIn('status',['pending','process'])->count(); @endphp
                        @if($pendingComplaintCount > 0)
                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-black" style="background:rgba(250,204,21,0.2);color:#facc15;">{{ $pendingComplaintCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.dues') }}"
                       class="nav-item {{ request()->routeIs('admin.dues*') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Kas & Iuran RT</span>
                    </a>
                @else
                    <a href="{{ route('warga.dashboard') }}"
                       class="nav-item {{ request()->routeIs('warga.dashboard') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard Warga</span>
                    </a>
                    <a href="{{ route('warga.letters') }}"
                       class="nav-item {{ request()->routeIs('warga.letters*') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Pengajuan Surat</span>
                    </a>
                    <a href="{{ route('warga.complaints') }}"
                       class="nav-item {{ request()->routeIs('warga.complaints*') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        <span>Lapor Pengaduan</span>
                    </a>
                    <a href="{{ route('warga.dues') }}"
                       class="nav-item {{ request()->routeIs('warga.dues*') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Iuran Bulanan</span>
                    </a>
                    <a href="{{ route('warga.profile') }}"
                       class="nav-item {{ request()->routeIs('warga.profile*') ? 'active' : '' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Profil Saya</span>
                    </a>
                @endif
            </nav>

            <!-- Divider -->
            <div class="my-4 border-t" style="border-color:#1a2235;"></div>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item w-full justify-between text-rose-400 hover:text-rose-300" style="border:1px solid #1a2235;" onmouseover="this.style.background='rgba(239,68,68,0.1)';" onmouseout="this.style.background='transparent';">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar dari Sistem</span>
                    </span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══════════════════════════════════════ -->
    <!-- MAIN CONTENT AREA                        -->
    <!-- ═══════════════════════════════════════ -->
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden relative z-10">

        <!-- Topbar -->
        <header class="sira-topbar h-[60px] px-5 sm:px-7 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                <!-- Mobile menu toggle -->
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-400 hover:text-white transition" style="background-color:#0f1625; border:1px solid #1a2235;">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <!-- Breadcrumb -->
                <div class="flex items-center gap-2 text-xs font-bold">
                    <span style="color:#334155;">SIRA</span>
                    <span style="color:#1a2235;">/</span>
                    <span class="text-white">{{ $title ?? 'Dashboard' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Online status -->
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.2);color:#34d399;">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse inline-block"></span>
                    <span>Sistem Online</span>
                </div>
                <!-- Date -->
                <div class="hidden md:block text-xs font-medium" style="color:#4b5778;">{{ date('d F Y') }}</div>
                <!-- User avatar -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-xl transition" style="background-color:#0f1625; border:1px solid #1a2235;">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center font-black text-xs"
                             style="background: linear-gradient(135deg, #ec4899, #facc15); color: #0c0f17;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <svg class="w-3 h-3" :class="open ? 'rotate-180' : ''" style="color:#4b5778; transition: transform 0.2s;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false"
                         x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95 translate-y-1" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         class="absolute right-0 top-12 w-60 rounded-2xl p-2 z-50 shadow-xl animate-slidedown"
                         style="background:#0d121c; border:1px solid #1a2235;">
                        <!-- User info -->
                        <div class="px-3 py-3 mb-1" style="border-bottom:1px solid #1a2235;">
                            <div class="font-bold text-white text-sm truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[11px] truncate mt-0.5" style="color:#4b5778;">{{ auth()->user()->email }}</div>
                            <div class="text-[10px] font-mono mt-0.5" style="color:#ec4899;">NIK: {{ auth()->user()->nik }}</div>
                        </div>
                        @if(!auth()->user()->isAdmin() && auth()->user()->is_verified)
                            <a href="{{ route('warga.profile') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold transition" style="color:#94a3b8;" onmouseover="this.style.background='rgba(255,255,255,0.05)';this.style.color='#f1f5f9';" onmouseout="this.style.background='transparent';this.style.color='#94a3b8';">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Profil & Data Kependudukan
                            </a>
                        @endif
                        <div style="border-top:1px solid #1a2235; margin-top:4px; padding-top:4px;">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold transition" style="color:#f87171;" onmouseover="this.style.background='rgba(239,68,68,0.1)';" onmouseout="this.style.background='transparent';">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Keluar / Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Scrollable main body -->
        <main class="flex-1 overflow-y-auto p-5 sm:p-7 lg:p-9 fade-in">

            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="mb-6 p-4 rounded-2xl flex items-center justify-between"
                     style="background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.25);color:#6ee7b7;">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl flex items-center justify-center font-black text-sm" style="background:rgba(16,185,129,0.2);color:#34d399;">✓</span>
                        <span class="text-sm font-bold text-white">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" style="color:#34d399;" class="hover:opacity-70 transition text-lg leading-none">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-6 p-4 rounded-2xl flex items-center justify-between"
                     style="background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.25);color:#fca5a5;">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-xl flex items-center justify-center font-black text-sm" style="background:rgba(239,68,68,0.2);color:#f87171;">✕</span>
                        <span class="text-sm font-bold text-white">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" style="color:#f87171;" class="hover:opacity-70 transition text-lg leading-none">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl" style="background:rgba(245,158,11,0.12);border:1px solid rgba(245,158,11,0.25);">
                    <div class="flex items-center gap-2 mb-2 text-sm font-bold" style="color:#fcd34d;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Ada kesalahan pada input:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs" style="color:#fde68a;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

</body>
</html>

