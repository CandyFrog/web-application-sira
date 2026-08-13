<x-app-layout title="Dashboard Pengurus RT - SIRA">
    
    <!-- Welcome Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-3 py-1 bg-gradient-to-r from-pink-100 to-amber-100 border border-pink-200/60 text-pink-700 rounded-full text-[11px] font-extrabold uppercase tracking-wider">
                    🏡 Dashboard Pengurus RT 05 / RW 02
                </span>
                <span class="text-xs text-slate-400 font-medium">{{ date('l, d F Y') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight leading-tight">
                Ringkasan Layanan & Statistik RT
            </h1>
            <p class="text-xs text-slate-500 mt-1 font-medium">Selamat datang kembali, <strong class="text-pink-600">{{ auth()->user()->name }}</strong>. Berikut adalah ringkasan aktivitas warga hari ini.</p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.warga') }}" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs shadow-sm hover:bg-slate-50 hover:-translate-y-0.5 transition-all">
                + Tambah Warga
            </a>
            <a href="{{ route('admin.dues') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-400 text-white font-bold text-xs shadow-md shadow-pink-500/20 hover:from-pink-600 hover:-translate-y-0.5 transition-all">
                ⚡ Tagihan Iuran
            </a>
        </div>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        
        <!-- Card 1: Total Warga -->
        <a href="{{ route('admin.warga') }}" class="group relative bg-white rounded-3xl p-6 border border-pink-100/80 shadow-sm hover:shadow-lg hover:shadow-pink-500/10 hover:-translate-y-1 transition-all duration-200 overflow-hidden cursor-pointer">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-pink-50 rounded-full border border-pink-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-pink-600">Total Warga RT</span>
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-pink-500 to-rose-400 text-white flex items-center justify-center shadow-md shadow-pink-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div class="text-4xl font-extrabold text-slate-800">{{ $totalWarga }}</div>
                <div class="text-[11px] text-slate-500 font-semibold mt-1 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>
                    Warga Aktif Terverifikasi
                </div>
            </div>
        </a>

        <!-- Card 2: Surat Pending -->
        <a href="{{ route('admin.letters') }}?status=pending" class="group relative bg-white rounded-3xl p-6 border border-amber-100/80 shadow-sm hover:shadow-lg hover:shadow-amber-500/10 hover:-translate-y-1 transition-all duration-200 overflow-hidden cursor-pointer">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-amber-50 rounded-full border border-amber-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Surat Pending</span>
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-400 to-orange-400 text-white flex items-center justify-center shadow-md shadow-amber-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
                <div class="text-4xl font-extrabold text-slate-800">{{ $pendingLetters }}</div>
                <div class="text-[11px] text-amber-700 font-semibold mt-1 flex items-center gap-1">
                    @if($pendingLetters > 0)
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse inline-block"></span>
                        Perlu Tindakan Segera
                    @else
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>
                        Semua Sudah Diproses
                    @endif
                </div>
            </div>
        </a>

        <!-- Card 3: Pengaduan Aktif -->
        <a href="{{ route('admin.complaints') }}" class="group relative bg-white rounded-3xl p-6 border border-sky-100/80 shadow-sm hover:shadow-lg hover:shadow-sky-500/10 hover:-translate-y-1 transition-all duration-200 overflow-hidden cursor-pointer">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-sky-50 rounded-full border border-sky-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-sky-700">Pengaduan Aktif</span>
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-500 text-white flex items-center justify-center shadow-md shadow-sky-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                </div>
                <div class="text-4xl font-extrabold text-slate-800">{{ $unresolvedComplaints }}</div>
                <div class="text-[11px] text-sky-700 font-semibold mt-1 flex items-center gap-1">
                    @if($unresolvedComplaints > 0)
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse inline-block"></span>
                        Perlu Penanganan RT
                    @else
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>
                        Semua Sudah Ditangani
                    @endif
                </div>
            </div>
        </a>

        <!-- Card 4: Total Kas Terkumpul -->
        <a href="{{ route('admin.dues') }}" class="group relative bg-white rounded-3xl p-6 border border-emerald-100/80 shadow-sm hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 transition-all duration-200 overflow-hidden cursor-pointer">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-50 rounded-full border border-emerald-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Total Kas Iuran</span>
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white flex items-center justify-center shadow-md shadow-emerald-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="text-xl font-extrabold text-slate-800">Rp {{ number_format($totalDuesCollected, 0, ',', '.') }}</div>
                <div class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>
                    Total Lunas Seluruh Periode
                </div>
            </div>
        </a>

    </div>

    <!-- Main Grid: Verification Queue (7col) + Dues Chart (5col) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
        
        <!-- Warga Verification Queue -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-800">Antrean Verifikasi Warga Baru</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Setujui pendaftaran agar warga dapat menggunakan layanan SIRA</p>
                </div>
                @if($unverifiedWarga->count() > 0)
                    <span class="px-3 py-1.5 bg-amber-100 text-amber-800 text-xs font-extrabold rounded-full border border-amber-200 animate-pulse">
                        {{ $unverifiedWarga->count() }} Menunggu
                    </span>
                @else
                    <span class="px-3 py-1.5 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full border border-emerald-200">
                        ✓ Semua Terverifikasi
                    </span>
                @endif
            </div>

            @if($unverifiedWarga->count() > 0)
                <div class="space-y-3">
                    @foreach($unverifiedWarga as $w)
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl bg-amber-50/60 border border-amber-100 hover:bg-amber-50 transition">
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-400 text-white font-extrabold flex items-center justify-center text-sm shadow shrink-0">
                                    {{ strtoupper(substr($w->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-sm">{{ $w->name }}</div>
                                    <div class="font-mono text-[11px] text-pink-600 font-bold">{{ $w->nik }}</div>
                                    <div class="text-[10px] text-slate-500 truncate">{{ $w->phone }} &bull; {{ Str::limit($w->address, 40) }}</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <form method="POST" action="{{ route('admin.warga.verify', $w->id) }}">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Setujui
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.warga.destroy', $w->id) }}" onsubmit="return confirm('Tolak & hapus pendaftaran {{ $w->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 font-bold text-xs transition">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-10 text-center">
                    <div class="text-4xl mb-3">✅</div>
                    <div class="text-sm font-semibold text-slate-700">Tidak ada antrean verifikasi warga baru</div>
                    <div class="text-xs text-slate-400 mt-1">Semua warga RT sudah terverifikasi dan aktif.</div>
                </div>
            @endif
        </div>

        <!-- Rekapitulasi Iuran per Bulan -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-800">Rekapitulasi Kas Iuran</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Total penerimaan per bulan</p>
                </div>
            </div>

            <div class="space-y-3 flex-1">
                @forelse($duesByMonth as $dbm)
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-emerald-50/50 hover:border-emerald-100 transition-all group">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 font-bold text-xs group-hover:bg-emerald-500 group-hover:text-white transition-all">
                            💰
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-bold text-slate-800">{{ $dbm->month_year }}</div>
                            <div class="text-[10px] text-emerald-600 font-semibold">Iuran Masuk (Lunas)</div>
                        </div>
                        <div class="font-extrabold text-slate-800 text-sm shrink-0">
                            Rp {{ number_format($dbm->total, 0, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">
                        <div class="text-3xl mb-2">📊</div>
                        Belum ada rekaman penerimaan iuran.
                    </div>
                @endforelse
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.dues') }}" class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-bold text-xs shadow-md hover:-translate-y-0.5 transition-all">
                    Kelola Selengkapnya &rarr;
                </a>
            </div>
        </div>

    </div>

    <!-- Secondary Grid: Letter Queue + Complaint Queue -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Pending Letters Queue -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-slate-800">Antrian Surat Pending</h3>
                    <p class="text-[11px] text-slate-400">Tinjau dan setujui pengajuan surat warga</p>
                </div>
                <a href="{{ route('admin.letters') }}" class="text-xs font-bold text-pink-600 hover:underline flex items-center gap-1">
                    Semua &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @forelse($recentPendingLetters as $l)
                    <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-amber-50/60 border border-amber-100 hover:bg-amber-50 transition">
                        <div class="w-9 h-9 rounded-xl bg-amber-200 text-amber-900 flex items-center justify-center font-extrabold text-sm shrink-0">
                            {{ strtoupper(substr($l->user->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-slate-800 text-xs">{{ $l->user->name }}</div>
                            <div class="text-pink-600 font-semibold text-[11px]">{{ $l->letter_type }}</div>
                            <div class="text-[10px] text-slate-400 truncate">{{ $l->purpose }}</div>
                        </div>
                        <a href="{{ route('admin.letters') }}" class="px-3 py-1.5 rounded-xl bg-amber-300 hover:bg-amber-400 text-amber-950 font-bold text-[11px] shrink-0 transition">
                            Tinjau
                        </a>
                    </div>
                @empty
                    <div class="py-6 text-center text-slate-400 text-xs bg-slate-50 rounded-2xl border border-slate-100">
                        ✅ Tidak ada pengajuan surat pending.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Complaints -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-slate-800">Pengaduan Terbaru</h3>
                    <p class="text-[11px] text-slate-400">Pantau & tindaklanjuti laporan warga</p>
                </div>
                <a href="{{ route('admin.complaints') }}" class="text-xs font-bold text-pink-600 hover:underline flex items-center gap-1">
                    Semua &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @forelse($recentComplaints as $c)
                    <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-white hover:border-slate-200 hover:shadow-sm transition">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-pink-400 to-amber-400 text-white flex items-center justify-center font-extrabold text-sm shrink-0">
                            {{ strtoupper(substr($c->user->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-slate-800 text-xs">{{ $c->title }}</div>
                            <div class="text-[10px] text-slate-500">Oleh: {{ $c->user->name }}</div>
                        </div>
                        @if($c->status === 'pending')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200 shrink-0">Pending</span>
                        @elseif($c->status === 'process')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-sky-100 text-sky-800 border border-sky-200 shrink-0">Diproses</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0">Selesai</span>
                        @endif
                    </div>
                @empty
                    <div class="py-6 text-center text-slate-400 text-xs bg-slate-50 rounded-2xl border border-slate-100">
                        ✅ Tidak ada pengaduan aktif.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
