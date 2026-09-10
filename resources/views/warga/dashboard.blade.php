<x-app-layout title="Dashboard Warga - SIRA">
    
    <!-- Top Greeting Banner (Ala Gambar 4 & 5) -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="px-3 py-1 rounded-full bg-brand-yellow/15 border border-brand-yellow/30 text-brand-yellow text-[10px] font-black uppercase tracking-widest">
                    Warga RT 05 / RW 02
                </span>
                <span class="text-xs text-slate-500 font-medium">&bull; {{ date('l, d F Y') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                Selamat Datang, <span class="text-brand-pink">{{ auth()->user()->name }}</span> 👋
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">
                Kelola surat pengantar mandiri, laporkan aspirasi lingkungan, dan cek iuran bulanan Anda.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('warga.letters') }}" class="px-5 py-3 rounded-2xl bg-gradient-to-r from-brand-pink to-brand-yellow hover:brightness-110 text-slate-950 font-black text-xs shadow-lg shadow-brand-pink/20 transition-all flex items-center gap-2">
                <span>+ Ajukan Surat Baru</span>
                <span>&rarr;</span>
            </a>
            <a href="{{ route('warga.complaints') }}" class="px-5 py-3 rounded-2xl bg-app-card hover:bg-app-cardHover border border-app-border text-white font-extrabold text-xs transition">
                📢 Lapor Pengaduan
            </a>
        </div>
    </div>

    <!-- Dues Highlight Card (Bento Widget ala Gambar 4 & 5) -->
    <div class="mb-8">
        <div class="sira-card rounded-3xl p-6 sm:p-7 border sira-border flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-2 h-full {{ $currentDue->status === 'paid' ? 'bg-emerald-400' : 'bg-amber-400' }}"></div>

            <div class="flex items-start gap-4">
                <div class="w-13 h-13 rounded-2xl flex items-center justify-center shrink-0 font-bold text-xl p-3"
                     style="{{ $currentDue->status === 'paid' ? 'background-color: rgba(52, 211, 153, 0.15); border: 1px solid rgba(52, 211, 153, 0.3); color: #34d399;' : 'background-color: rgba(250, 204, 21, 0.15); border: 1px solid rgba(250, 204, 21, 0.3); color: #facc15;' }}">
                    @if($currentDue->status === 'paid')
                        ✓
                    @else
                        💳
                    @endif
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-300">Tagihan Iuran Warga</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase border"
                              style="{{ $currentDue->status === 'paid' ? 'background-color: rgba(52, 211, 153, 0.15); color: #34d399; border-color: rgba(52, 211, 153, 0.3);' : 'background-color: rgba(250, 204, 21, 0.15); color: #facc15; border-color: rgba(250, 204, 21, 0.3);' }}">
                            {{ $currentDue->month_year }}
                        </span>
                    </div>

                    <div class="text-2xl sm:text-3xl font-black text-white mt-1">
                        Rp {{ number_format($currentDue->amount, 0, ',', '.') }}
                    </div>

                    <p class="text-xs text-slate-300 mt-1 font-medium">
                        Status: 
                        @if($currentDue->status === 'paid')
                            <strong class="text-emerald-400 font-black">LUNAS</strong> (Tgl Bayar: {{ $currentDue->payment_date ? $currentDue->payment_date->format('d M Y') : 'Terkonfirmasi' }})
                        @else
                            <strong class="text-amber-300 font-black">BELUM DIBAYAR</strong>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if($currentDue->status === 'unpaid')
                    <a href="{{ route('warga.dues') }}" class="w-full sm:w-auto px-6 py-3 rounded-2xl brand-gradient-btn text-slate-950 font-black text-xs shadow-md transition text-center">
                        Bayar Sekarang / Upload Bukti &rarr;
                    </a>
                @else
                    <a href="{{ route('warga.dues') }}" class="w-full sm:w-auto px-5 py-3 rounded-2xl bg-white/5 hover:bg-white/10 text-white font-extrabold text-xs transition text-center border sira-border">
                        Lihat Riwayat Iuran &rarr;
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main 2-Column Grid: Letters Summary & Complaint Feed (Ala Gambar 4 & 5) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left 5-Cols: Recent Letter Requests -->
        <div class="lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between pb-2">
                <h3 class="text-sm font-extrabold text-white tracking-tight uppercase tracking-wider text-slate-400">Status Surat Saya</h3>
                <a href="{{ route('warga.letters') }}" class="text-xs font-extrabold text-brand-pink hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="space-y-3">
                @forelse($recentLetters as $letter)
                    <div class="sira-card rounded-3xl p-5 border sira-border shadow-sm hover:border-pink-500/40 transition">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <span class="font-extrabold text-white text-sm">{{ $letter->letter_type }}</span>
                            @if($letter->status === 'pending')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-500/15 text-amber-300 border border-amber-500/30">🟡 Pending</span>
                            @elseif($letter->status === 'approved')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">🟢 Disetujui</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-500/15 text-rose-300 border border-rose-500/30">🔴 Ditolak</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-400 line-clamp-2 mb-3">{{ $letter->purpose }}</p>
                        <div class="text-[11px] text-slate-500 font-medium border-t border-app-border pt-2.5 flex justify-between items-center">
                            <span>Tgl: {{ $letter->created_at->format('d M Y') }}</span>
                            @if($letter->status === 'approved')
                                <a href="{{ route('admin.letters.print', $letter->id) }}" class="text-brand-pink font-bold text-xs hover:underline flex items-center gap-1">
                                    <span>Cetak PDF</span>
                                    <span>&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-app-card border border-app-border rounded-3xl p-8 text-center text-slate-500 text-xs">
                        Belum ada riwayat pengajuan surat.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right 7-Cols: Recent Complaints Feed -->
        <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between pb-2">
                <h3 class="text-sm font-extrabold text-white tracking-tight uppercase tracking-wider text-slate-400">Feed Pengaduan Terkini Warga</h3>
                <a href="{{ route('warga.complaints') }}" class="text-xs font-extrabold text-brand-pink hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="space-y-4">
                @forelse($recentComplaints as $complaint)
                    <div class="sira-card rounded-3xl p-6 border sira-border shadow-sm">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-brand-pink to-brand-yellow text-slate-950 font-black text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($complaint->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-xs font-extrabold text-white">{{ $complaint->user->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $complaint->created_at->diffForHumans() }}</div>
                                </div>
                            </div>

                            @if($complaint->status === 'pending')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-500/15 text-amber-300 border border-amber-500/30">🟡 Pending</span>
                            @elseif($complaint->status === 'process')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-sky-500/15 text-sky-300 border border-sky-500/30">🔵 Diproses</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">🟢 Selesai</span>
                            @endif
                        </div>

                        <h4 class="font-extrabold text-white text-sm mb-1">{{ $complaint->title }}</h4>
                        <p class="text-xs text-slate-300 leading-relaxed mb-3">{{ $complaint->description }}</p>

                        @if($complaint->photo)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Bukti" class="w-full max-h-48 object-cover rounded-2xl border border-white/10">
                            </div>
                        @endif

                        @if($complaint->admin_response)
                            <div class="p-3 bg-brand-pink/10 border border-brand-pink/20 rounded-2xl text-xs text-slate-200">
                                <strong class="text-brand-pink block text-[10px] uppercase font-black mb-0.5">Tanggapan Resmi RT:</strong>
                                {{ $complaint->admin_response }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-app-card border border-app-border rounded-3xl p-8 text-center text-slate-500 text-xs">
                        Belum ada laporan pengaduan lingkungan.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
