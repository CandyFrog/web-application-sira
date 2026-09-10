<x-app-layout title="Overview Dashboard - SIRA">
    
    <!-- Top Greeting & Header Bar (Ala Gambar 5 Quantix) -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border"
                      style="background-color: rgba(236, 72, 153, 0.15); border-color: rgba(236, 72, 153, 0.35); color: #f472b6;">
                    RT 05 / RW 02 Kebayoran
                </span>
                <span class="text-xs text-slate-400 font-bold">&bull; {{ date('l, d F Y') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                Ringkasan Layanan &amp; Aktivitas RT
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 font-medium">
                Selamat datang kembali, <strong class="text-pink-400 font-extrabold">{{ auth()->user()->name }}</strong>. Berikut adalah data terkini hari ini.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.warga') }}" 
               class="px-5 py-3 rounded-2xl text-slate-200 hover:text-white font-extrabold text-xs transition-all shadow-sm border border-slate-700 hover:border-slate-500"
               style="background-color: #151d2e;">
                + Tambah Warga
            </a>
            <a href="{{ route('admin.dues') }}" 
               class="px-5 py-3 rounded-2xl brand-gradient-btn text-slate-950 font-black text-xs shadow-lg shadow-pink-500/20 hover:brightness-110 transition-all">
                ⚡ Kelola Kas Iuran
            </a>
        </div>
    </div>

    <!-- 4 METRIC CARDS (PERSIS GAYA KARTU BITCOIN QUANTIX GAMBAR 5) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        
        <!-- Metric 1: Total Warga RT -->
        <a href="{{ route('admin.warga') }}" 
           class="group rounded-3xl p-6 transition-all duration-200 relative overflow-hidden shadow-xl border sira-border sira-card sira-card-hover block">
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-xs"
                         style="background-color: rgba(236, 72, 153, 0.2); color: #f472b6; border: 1px solid rgba(236, 72, 153, 0.4);">
                        👥
                    </div>
                    <div>
                        <div class="text-xs font-black text-white">Data Warga</div>
                        <div class="text-[10px] text-slate-400 font-semibold">RT 05 / RW 02</div>
                    </div>
                </div>
                <span class="text-xs text-slate-500 group-hover:text-pink-400 transition">&rarr;</span>
            </div>

            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Warga</div>
            <div class="text-3xl sm:text-4xl font-black text-white tracking-tight mt-1">
                {{ $totalWarga }} <span class="text-sm font-bold text-slate-400">Jiwa</span>
            </div>

            <div class="mt-4 pt-3 border-t sira-border flex items-center justify-between text-xs">
                <span class="text-emerald-400 font-extrabold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Warga Terverifikasi</span>
                </span>
                <span class="text-slate-400 font-mono text-[11px] font-bold">100% Aktif</span>
            </div>
        </a>

        <!-- Metric 2: Surat Pending -->
        <a href="{{ route('admin.letters') }}?status=pending" 
           class="group rounded-3xl p-6 transition-all duration-200 relative overflow-hidden shadow-xl border sira-border sira-card sira-card-hover block">
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-xs"
                         style="background-color: rgba(250, 204, 21, 0.2); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.4);">
                        📄
                    </div>
                    <div>
                        <div class="text-xs font-black text-white">Surat Pengantar</div>
                        <div class="text-[10px] text-slate-400 font-semibold">Verifikasi Berkas</div>
                    </div>
                </div>
                <span class="text-xs text-slate-500 group-hover:text-amber-400 transition">&rarr;</span>
            </div>

            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Menunggu Tinjauan</div>
            <div class="text-3xl sm:text-4xl font-black text-white tracking-tight mt-1">
                {{ $pendingLetters }} <span class="text-sm font-bold text-slate-400">Berkas</span>
            </div>

            <div class="mt-4 pt-3 border-t sira-border flex items-center justify-between text-xs">
                @if($pendingLetters > 0)
                    <span class="text-amber-300 font-extrabold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        <span>Perlu Tindakan RT</span>
                    </span>
                @else
                    <span class="text-emerald-400 font-extrabold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Semua Beres</span>
                    </span>
                @endif
                <span class="text-slate-400 text-[11px] font-bold">Respon Kilat</span>
            </div>
        </a>

        <!-- Metric 3: Pengaduan Aktif -->
        <a href="{{ route('admin.complaints') }}" 
           class="group rounded-3xl p-6 transition-all duration-200 relative overflow-hidden shadow-xl border sira-border sira-card sira-card-hover block">
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-xs"
                         style="background-color: rgba(56, 189, 248, 0.2); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.4);">
                        📢
                    </div>
                    <div>
                        <div class="text-xs font-black text-white">Laporan Warga</div>
                        <div class="text-[10px] text-slate-400 font-semibold">Fasilitas Lingkungan</div>
                    </div>
                </div>
                <span class="text-xs text-slate-500 group-hover:text-sky-400 transition">&rarr;</span>
            </div>

            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Pengaduan Berjalan</div>
            <div class="text-3xl sm:text-4xl font-black text-white tracking-tight mt-1">
                {{ $unresolvedComplaints }} <span class="text-sm font-bold text-slate-400">Laporan</span>
            </div>

            <div class="mt-4 pt-3 border-t sira-border flex items-center justify-between text-xs">
                @if($unresolvedComplaints > 0)
                    <span class="text-sky-300 font-extrabold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                        <span>Butuh Penanganan</span>
                    </span>
                @else
                    <span class="text-emerald-400 font-extrabold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Lingkungan Tertib</span>
                    </span>
                @endif
                <span class="text-slate-400 text-[11px] font-bold">24 Jam</span>
            </div>
        </a>

        <!-- Metric 4: Total Kas RT -->
        <a href="{{ route('admin.dues') }}" 
           class="group rounded-3xl p-6 transition-all duration-200 relative overflow-hidden shadow-xl border sira-border sira-card sira-card-hover block">
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-xs"
                         style="background-color: rgba(52, 211, 153, 0.2); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.4);">
                        💰
                    </div>
                    <div>
                        <div class="text-xs font-black text-white">Kas Iuran RT</div>
                        <div class="text-[10px] text-slate-400 font-semibold">Penerimaan Lunas</div>
                    </div>
                </div>
                <span class="text-xs text-slate-500 group-hover:text-emerald-400 transition">&rarr;</span>
            </div>

            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Saldo Terkumpul</div>
            <div class="text-2xl sm:text-3xl font-black text-white tracking-tight mt-1 truncate">
                Rp {{ number_format($totalDuesCollected, 0, ',', '.') }}
            </div>

            <div class="mt-4 pt-3 border-t sira-border flex items-center justify-between text-xs">
                <span class="text-emerald-400 font-extrabold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Masuk ke Rekening</span>
                </span>
                <span class="text-slate-400 font-mono text-[11px] font-bold">Mandiri</span>
            </div>
        </a>

    </div>

    <!-- MAIN GRID SECTION (Ala Gambar 5 Market Overview + Side Activities) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left 8 Cols: Verification Queue Table + Monthly Dues -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Bento Box: Verification Queue (Ala Market Overview Table Gambar 5) -->
            <div class="sira-card rounded-3xl p-6 sm:p-7 border sira-border shadow-2xl">
                <div class="flex items-center justify-between mb-6 pb-4 border-b sira-border">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-extrabold text-amber-400 uppercase tracking-widest">Antrean Verifikasi</span>
                            <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                        </div>
                        <h2 class="text-lg font-black text-white tracking-tight mt-0.5">Pendaftaran Warga Baru</h2>
                    </div>

                    @if($unverifiedWarga->count() > 0)
                        <span class="px-3.5 py-1 text-xs font-black rounded-full border border-amber-500/40"
                              style="background-color: rgba(250, 204, 21, 0.15); color: #facc15;">
                            {{ $unverifiedWarga->count() }} Menunggu Persetujuan
                        </span>
                    @else
                        <span class="px-3.5 py-1 text-xs font-bold text-emerald-400 rounded-full border border-emerald-500/30"
                              style="background-color: rgba(16, 185, 129, 0.15);">
                            ✓ Tidak Ada Antrean
                        </span>
                    @endif
                </div>

                @if($unverifiedWarga->count() > 0)
                    <div class="space-y-3">
                        @foreach($unverifiedWarga as $w)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-2xl border sira-border transition"
                                 style="background-color: #151d2e;">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center font-black text-sm text-slate-950 shrink-0 shadow-md"
                                         style="background: linear-gradient(135deg, #ec4899, #facc15);">
                                        {{ strtoupper(substr($w->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-black text-white text-sm">{{ $w->name }}</div>
                                        <div class="font-mono text-pink-400 text-xs font-bold">{{ $w->nik }}</div>
                                        <div class="text-[11px] text-slate-300 truncate mt-0.5">{{ $w->phone }} &bull; {{ Str::limit($w->address, 40) }}</div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <form method="POST" action="{{ route('admin.warga.verify', $w->id) }}">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-black text-xs shadow-md transition">
                                            Setujui Warga
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.warga.destroy', $w->id) }}" onsubmit="return confirm('Tolak & hapus pendaftaran {{ $w->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 font-bold text-xs transition border border-rose-500/30">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-10 text-center text-slate-400 text-xs">
                        <div class="text-3xl mb-2">🎉</div>
                        Semua pendaftaran warga baru sudah selesai diverifikasi.
                    </div>
                @endif
            </div>

            <!-- Bento Box: Rekapitulasi Kas RT Per Bulan -->
            <div class="sira-card rounded-3xl p-6 sm:p-7 border sira-border shadow-2xl">
                <div class="flex items-center justify-between mb-6 pb-4 border-b sira-border">
                    <div>
                        <span class="text-xs font-extrabold text-emerald-400 uppercase tracking-widest">Catatan Kas</span>
                        <h2 class="text-lg font-black text-white tracking-tight mt-0.5">Rekapitulasi Kas Iuran Per Bulan</h2>
                    </div>
                    <a href="{{ route('admin.dues') }}" class="text-xs font-bold text-amber-300 hover:underline">
                        Kelola Seluruh Kas &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($duesByMonth as $dbm)
                        <div class="p-4 rounded-2xl border sira-border flex items-center justify-between gap-3"
                             style="background-color: #151d2e;">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-base"
                                     style="background-color: rgba(52, 211, 153, 0.15); border: 1px solid rgba(52, 211, 153, 0.3); color: #34d399;">
                                    💰
                                </div>
                                <div>
                                    <div class="text-xs font-black text-white">{{ $dbm->month_year }}</div>
                                    <div class="text-[10px] text-emerald-400 font-bold">Terkumpul Lunas</div>
                                </div>
                            </div>
                            <div class="text-sm font-black text-white">
                                Rp {{ number_format($dbm->total, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 py-8 text-center text-slate-400 text-xs">
                            Belum ada riwayat penerimaan kas yang tercatat.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right 4 Cols: Quick Letter Review & Recent Complaints -->
        <div class="lg:col-span-4 space-y-8">
            
            <!-- Quick Review Pending Letters -->
            <div class="sira-card rounded-3xl p-6 border sira-border shadow-2xl">
                <div class="flex items-center justify-between mb-4 pb-3 border-b sira-border">
                    <div>
                        <h3 class="text-sm font-black text-white">Surat Menunggu Tinjauan</h3>
                        <p class="text-[11px] text-slate-400 font-medium">Permohonan warga RT 05</p>
                    </div>
                    <a href="{{ route('admin.letters') }}" class="text-[11px] font-black text-pink-400 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($recentPendingLetters as $l)
                        <div class="p-3.5 rounded-2xl border sira-border flex items-center justify-between gap-3"
                             style="background-color: #151d2e;">
                            <div class="min-w-0">
                                <div class="font-black text-white text-xs truncate">{{ $l->user->name }}</div>
                                <div class="text-amber-300 font-bold text-[11px] mt-0.5 truncate">{{ $l->letter_type }}</div>
                            </div>
                            <a href="{{ route('admin.letters') }}" 
                               class="px-3.5 py-1.5 rounded-xl text-slate-950 font-black text-[11px] shrink-0 transition"
                               style="background-color: #facc15;">
                                Proses
                            </a>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            ✓ Tidak ada surat pending
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Complaints Activity -->
            <div class="sira-card rounded-3xl p-6 border sira-border shadow-2xl">
                <div class="flex items-center justify-between mb-4 pb-3 border-b sira-border">
                    <div>
                        <h3 class="text-sm font-black text-white">Laporan Pengaduan Baru</h3>
                        <p class="text-[11px] text-slate-400 font-medium">Fasilitas lingkungan RT</p>
                    </div>
                    <a href="{{ route('admin.complaints') }}" class="text-[11px] font-black text-pink-400 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($recentComplaints as $c)
                        <div class="p-3.5 rounded-2xl border sira-border" style="background-color: #151d2e;">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-black text-white text-xs truncate">{{ $c->title }}</span>
                                @if($c->status === 'pending')
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-amber-500/20 text-amber-300 border border-amber-500/40 shrink-0">Pending</span>
                                @elseif($c->status === 'process')
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-sky-500/20 text-sky-300 border border-sky-500/40 shrink-0">Diproses</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 shrink-0">Selesai</span>
                                @endif
                            </div>
                            <div class="text-[11px] text-slate-300 line-clamp-1">{{ $c->description }}</div>
                            <div class="text-[10px] text-slate-400 mt-1.5 font-bold">Oleh: {{ $c->user->name }}</div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">
                            ✓ Belum ada laporan pengaduan
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</x-app-layout>
