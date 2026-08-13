<x-app-layout title="Dashboard Warga - SIRA">
    
    <!-- Welcome Header Card -->
    <div class="relative bg-gradient-to-r from-pink-500 via-pink-600 to-rose-500 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-pink-500/20 mb-8 overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-64 h-64 bg-amber-300/20 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-bold tracking-wider uppercase mb-3">
                    RT 05 / RW 02 &bull; Kelurahan Mandiri
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Selamat Datang, {{ auth()->user()->name }} 👋
                </h1>
                <p class="text-pink-100 text-xs sm:text-sm mt-1 max-w-xl font-medium">
                    Akses mudah untuk pengajuan surat pengantar, lapor pengaduan lingkungan, dan pantau status iuran bulanan RT secara transparan.
                </p>
            </div>

            <!-- Quick Action Shortcut Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('warga.letters') }}" class="px-5 py-3 rounded-2xl bg-white text-pink-600 font-bold text-xs shadow-md hover:bg-amber-300 hover:text-amber-900 transition-all duration-200 hover:-translate-y-0.5">
                    + Ajukan Surat
                </a>
                <a href="{{ route('warga.complaints') }}" class="px-5 py-3 rounded-2xl bg-amber-300 text-amber-900 font-bold text-xs shadow-md hover:bg-white hover:text-pink-600 transition-all duration-200 hover:-translate-y-0.5">
                    📢 Lapor Pengaduan
                </a>
            </div>
        </div>
    </div>

    <!-- Dues Highlight Widget Card -->
    <div class="mb-8">
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-2 h-full {{ $currentDue->status === 'paid' ? 'bg-emerald-500' : 'bg-amber-400' }}"></div>

            <div class="flex items-start gap-4">
                <div class="w-14 h-14 rounded-2xl {{ $currentDue->status === 'paid' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-800' }} flex items-center justify-center shrink-0 shadow-inner">
                    @if($currentDue->status === 'paid')
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @else
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Iuran Bulanan RT</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase border {{ $currentDue->status === 'paid' ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-amber-100 text-amber-800 border-amber-200' }}">
                            {{ $currentDue->month_year }}
                        </span>
                    </div>

                    <div class="text-2xl font-extrabold text-slate-800 mt-1">
                        Rp {{ number_format($currentDue->amount, 0, ',', '.') }}
                    </div>

                    <p class="text-xs text-slate-500 mt-1">
                        Status Pembayaran: 
                        @if($currentDue->status === 'paid')
                            <strong class="text-emerald-600">LUNAS</strong> (Tgl Bayar: {{ $currentDue->payment_date ? $currentDue->payment_date->format('d M Y') : 'Dikonfirmasi' }})
                        @else
                            <strong class="text-amber-600">BELUM DIBAYAR</strong>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if($currentDue->status === 'unpaid')
                    <a href="{{ route('warga.dues') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-amber-300 hover:bg-amber-400 text-amber-950 font-bold text-xs shadow-md transition-all duration-200 text-center">
                        Bayar Sekarang / Upload Bukti
                    </a>
                @else
                    <a href="{{ route('warga.dues') }}" class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition text-center">
                        Lihat Riwayat Iuran
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main 2-Column Grid: Letters Summary & Complaint Feed -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left 1-Col: Recent Letter Requests -->
        <div class="space-y-4 lg:col-span-1">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-800 tracking-tight">Status Surat Saya</h3>
                <a href="{{ route('warga.letters') }}" class="text-xs font-bold text-pink-600 hover:underline">Lihat Semua &rarr;</a>
            </div>

            @forelse($recentLetters as $letter)
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm transition-all duration-200 hover:shadow-md">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <span class="font-bold text-slate-800 text-sm">{{ $letter->letter_type }}</span>
                        @if($letter->status === 'pending')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">Pending</span>
                        @elseif($letter->status === 'approved')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Disetujui</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">Ditolak</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $letter->purpose }}</p>
                    <div class="text-[11px] text-slate-400 font-medium border-t border-slate-100 pt-2 flex justify-between">
                        <span>Diajukan: {{ $letter->created_at->format('d M Y') }}</span>
                        @if($letter->letter_number)
                            <span class="font-mono text-pink-600 font-bold">{{ $letter->letter_number }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl p-6 border border-slate-200 text-center">
                    <p class="text-xs text-slate-400">Belum ada riwayat pengajuan surat.</p>
                    <a href="{{ route('warga.letters') }}" class="inline-block mt-3 px-4 py-2 rounded-xl bg-pink-50 text-pink-600 font-bold text-xs hover:bg-pink-100 transition">
                        + Buat Pengajuan Pertama
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Right 2-Col: Recent Complaints Feed -->
        <div class="space-y-4 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-800 tracking-tight">Feed Pengaduan Warga Terkini</h3>
                <a href="{{ route('warga.complaints') }}" class="text-xs font-bold text-pink-600 hover:underline">Lihat Semua / Buat Laporan &rarr;</a>
            </div>

            <div class="space-y-4">
                @forelse($recentComplaints as $complaint)
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm transition-all duration-200 hover:shadow-md">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-pink-400 to-amber-300 text-white font-bold text-xs flex items-center justify-center">
                                    {{ strtoupper(substr($complaint->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-800">{{ $complaint->user->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $complaint->created_at->diffForHumans() }}</div>
                                </div>
                            </div>

                            <div>
                                @if($complaint->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        🟡 Menunggu Process (Pending)
                                    </span>
                                @elseif($complaint->status === 'process')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 border border-sky-200">
                                        🔵 Sedang Diproses RT
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        🟢 Selesai Ditindaklanjuti
                                    </span>
                                @endif
                            </div>
                        </div>

                        <h4 class="font-bold text-slate-800 text-sm mb-1">{{ $complaint->title }}</h4>
                        <p class="text-xs text-slate-600 leading-relaxed mb-3">{{ $complaint->description }}</p>

                        @if($complaint->photo)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Bukti lokasi" class="w-full max-h-48 object-cover rounded-xl border border-slate-100">
                            </div>
                        @endif

                        @if($complaint->admin_response)
                            <div class="p-3 bg-pink-50/70 border border-pink-100 rounded-xl text-xs text-pink-950 font-medium">
                                <strong class="text-pink-700 block text-[11px] uppercase tracking-wider mb-0.5">Tanggapan Pengurus RT:</strong>
                                {{ $complaint->admin_response }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-2xl p-8 border border-slate-200 text-center">
                        <p class="text-xs text-slate-400">Belum ada pengaduan fasilitas/lingkungan yang dilaporkan.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
