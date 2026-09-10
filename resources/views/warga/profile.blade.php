<x-app-layout title="Profil Saya - SIRA">

    <!-- Profile Header Hero Card -->
    <div class="relative bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 rounded-3xl p-8 sm:p-10 text-white mb-8 overflow-hidden shadow-xl shadow-pink-500/20">
        <div class="absolute -right-12 -top-12 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -left-8 -bottom-8 w-48 h-48 bg-amber-300/20 rounded-full blur-xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-6">
            <!-- Avatar -->
            <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-4xl font-extrabold shadow-inner border-2 border-white/30 shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div class="flex-1">
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur rounded-full text-[11px] font-extrabold uppercase tracking-widest mb-2">
                    Warga Terverifikasi ✓ RT 05 / RW 02
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                    {{ $user->name }}
                </h1>
                <div class="flex flex-wrap gap-3 mt-2 text-pink-100 text-xs font-medium">
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $user->email }}
                    </span>
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $user->phone }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main 2-Column Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Left Column: Kependudukan Data Card (5 cols) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Data Kependudukan Card -->
            <div class="sira-card rounded-3xl p-6 sm:p-8 border sira-border shadow-xl">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-app-border">
                    <div class="w-10 h-10 rounded-2xl bg-brand-pink/15 text-brand-pink flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base font-black text-white">Data Kependudukan</h2>
                        <p class="text-[11px] text-slate-400">Informasi identitas resmi warga</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <!-- NIK Highlight -->
                    <div class="p-4 rounded-2xl border border-brand-pink/30" style="background: linear-gradient(135deg, rgba(236,72,153,0.1) 0%, rgba(250,204,21,0.05) 100%);">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-brand-pink mb-1">Nomor Induk Kependudukan (NIK)</div>
                        <div class="font-mono text-xl font-black text-white tracking-widest">{{ $user->nik }}</div>
                    </div>

                    <div class="grid grid-cols-1 gap-3">
                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/5">
                            <div class="w-8 h-8 rounded-xl bg-white/10 text-slate-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</div>
                                <div class="font-bold text-white text-sm">{{ $user->name }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/5">
                            <div class="w-8 h-8 rounded-xl bg-white/10 text-slate-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Alamat Email</div>
                                <div class="font-bold text-white text-sm">{{ $user->email }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/5">
                            <div class="w-8 h-8 rounded-xl bg-white/10 text-slate-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nomor HP / WhatsApp</div>
                                <div class="font-bold text-white text-sm">{{ $user->phone }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/5">
                            <div class="w-8 h-8 rounded-xl bg-white/10 text-slate-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Alamat Domisili</div>
                                <div class="font-bold text-white text-sm leading-relaxed">{{ $user->address }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Verifikasi -->
                <div class="mt-6 pt-4 border-t border-app-border">
                    <div class="flex items-center gap-3 p-3 rounded-2xl border border-emerald-500/30" style="background: rgba(52,211,153,0.1);">
                        <div class="w-8 h-8 rounded-xl bg-emerald-500 text-slate-950 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <div class="text-xs font-black text-emerald-400">Status Akun Terverifikasi</div>
                            <div class="text-[10px] text-emerald-300/80 font-medium">Diverifikasi oleh Pengurus RT 05 / RW 02</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Activity Stats (7 cols) -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Activity Statistics Cards -->
            <div>
                <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-4">Ringkasan Aktivitas Layanan</h3>
                <div class="grid grid-cols-3 gap-4">
                    <!-- Letters Stats -->
                    <div class="sira-card rounded-2xl p-5 border sira-border shadow-lg text-center hover:-translate-y-0.5 transition-all duration-200">
                        <div class="text-3xl font-black text-brand-pink">{{ $totalLetters }}</div>
                        <div class="text-xs text-slate-400 font-semibold mt-1">Total Surat Diajukan</div>
                        <div class="mt-2 text-[11px] font-extrabold text-emerald-400">{{ $approvedLetters }} Disetujui</div>
                    </div>

                    <!-- Complaints Stats -->
                    <div class="sira-card rounded-2xl p-5 border sira-border shadow-lg text-center hover:-translate-y-0.5 transition-all duration-200">
                        <div class="text-3xl font-black text-brand-yellow">{{ $totalComplaints }}</div>
                        <div class="text-xs text-slate-400 font-semibold mt-1">Total Pengaduan</div>
                        <div class="mt-2 text-[11px] font-extrabold text-emerald-400">{{ $resolvedComplaints }} Selesai</div>
                    </div>

                    <!-- Dues Stats -->
                    <div class="sira-card rounded-2xl p-5 border sira-border shadow-lg text-center hover:-translate-y-0.5 transition-all duration-200">
                        <div class="text-3xl font-black text-emerald-400">{{ $paidDues }}</div>
                        <div class="text-xs text-slate-400 font-semibold mt-1">Iuran Lunas</div>
                        <div class="mt-2 text-[11px] font-extrabold text-amber-300">{{ $totalDues - $paidDues }} Belum Bayar</div>
                    </div>
                </div>
            </div>

            <!-- Quick Access Links -->
            <div class="sira-card rounded-3xl p-6 border sira-border shadow-xl">
                <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-4">Akses Cepat Layanan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="{{ route('warga.letters') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/5 hover:border-brand-pink/40 hover:bg-white/10 hover:-translate-y-0.5 transition-all duration-200 group">
                        <div class="w-12 h-12 rounded-2xl bg-brand-pink/15 text-brand-pink flex items-center justify-center text-xl shrink-0">
                            📄
                        </div>
                        <div>
                            <div class="font-bold text-white text-sm group-hover:text-brand-pink transition">Pengajuan Surat</div>
                            <div class="text-[11px] text-slate-400">KTP, SKCK, Domisili, dll</div>
                        </div>
                        <svg class="w-4 h-4 text-slate-500 group-hover:text-brand-pink ml-auto transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('warga.complaints') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/5 hover:border-brand-yellow/40 hover:bg-white/10 hover:-translate-y-0.5 transition-all duration-200 group">
                        <div class="w-12 h-12 rounded-2xl bg-brand-yellow/15 text-brand-yellow flex items-center justify-center text-xl shrink-0">
                            📢
                        </div>
                        <div>
                            <div class="font-bold text-white text-sm group-hover:text-brand-yellow transition">Lapor Pengaduan</div>
                            <div class="text-[11px] text-slate-400">Fasilitas, Lingkungan, dll</div>
                        </div>
                        <svg class="w-4 h-4 text-slate-500 group-hover:text-brand-yellow ml-auto transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('warga.dues') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/5 hover:border-emerald-400/40 hover:bg-white/10 hover:-translate-y-0.5 transition-all duration-200 group">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-400/15 text-emerald-400 flex items-center justify-center text-xl shrink-0">
                            💳
                        </div>
                        <div>
                            <div class="font-bold text-white text-sm group-hover:text-emerald-400 transition">Iuran Bulanan</div>
                            <div class="text-[11px] text-slate-400">Status &amp; Riwayat Pembayaran</div>
                        </div>
                        <svg class="w-4 h-4 text-slate-500 group-hover:text-emerald-400 ml-auto transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('warga.dashboard') }}" class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 border border-white/5 hover:border-sky-400/40 hover:bg-white/10 hover:-translate-y-0.5 transition-all duration-200 group">
                        <div class="w-12 h-12 rounded-2xl bg-sky-400/15 text-sky-400 flex items-center justify-center text-xl shrink-0">
                            🏠
                        </div>
                        <div>
                            <div class="font-bold text-white text-sm group-hover:text-sky-400 transition">Dashboard Utama</div>
                            <div class="text-[11px] text-slate-400">Ringkasan status terkini</div>
                        </div>
                        <svg class="w-4 h-4 text-slate-500 group-hover:text-sky-400 ml-auto transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- RT Info Card -->
            <div class="sira-card rounded-3xl p-6 border sira-border shadow-xl relative overflow-hidden">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-pink to-brand-yellow text-slate-950 flex items-center justify-center font-black text-xl shrink-0 shadow-lg shadow-brand-pink/20">S</div>
                    <div>
                        <h3 class="font-black text-sm text-white mb-2">Kontak Pengurus RT 05 / RW 02</h3>
                        <div class="space-y-1.5 text-xs text-slate-300">
                            <div>Ketua RT 05: <span class="font-bold text-white">Bapak Handoko</span></div>
                            <div>No. Telp / WA: <span class="font-bold text-brand-yellow">0812-9988-7766</span></div>
                            <div>Sekretariat: <span class="font-bold text-white">Jl. Mawar Indah No. 01, RT 05 / RW 02</span></div>
                            <div>Jam Pelayanan: <span class="font-bold text-white">Senin–Sabtu, 08.00–16.00 WIB</span></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
