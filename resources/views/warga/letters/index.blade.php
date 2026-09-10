<x-app-layout title="Pengajuan Surat - SIRA">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Pengajuan Surat Pengantar Online</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Buat surat pengantar resmi RT 05 / RW 02 secara mandiri tanpa perlu berkas fisik.</p>
    </div>

    <!-- Main 2-Column Grid (Ala Gambar 4 & 5) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Form Pengajuan Surat (5 cols) -->
        <div class="lg:col-span-5">
            <div class="bg-app-card rounded-3xl p-6 sm:p-7 border border-app-border shadow-xl">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-app-border">
                    <div class="w-10 h-10 rounded-2xl bg-brand-pink/15 text-brand-pink flex items-center justify-center font-bold text-lg">
                        ✍️
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-white">Form Pengajuan Surat</h2>
                        <p class="text-[11px] text-slate-400">Pilih jenis &amp; isi maksud surat</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-3.5 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs font-bold">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('warga.letters.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="letter_type" class="block text-xs font-extrabold uppercase tracking-wider text-slate-300 mb-2">
                            Jenis Surat Pengantar
                        </label>
                        <div class="relative">
                            <select id="letter_type" name="letter_type" required
                                class="w-full px-4 py-3.5 rounded-2xl bg-white/5 border border-white/10 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-brand-pink transition-all appearance-none cursor-pointer">
                                <option value="" disabled selected class="bg-app-base text-white">-- Pilih Jenis Surat --</option>
                                <option value="Pengantar KTP" class="bg-app-base text-white">📄 Pengantar Pembuatan / Perpanjangan KTP</option>
                                <option value="Pengantar SKCK" class="bg-app-base text-white">🛡️ Pengantar SKCK (Kepolisian)</option>
                                <option value="Surat Keterangan Domisili" class="bg-app-base text-white">🏠 Surat Keterangan Domisili</option>
                                <option value="Surat Keterangan Kelahiran" class="bg-app-base text-white">👶 Surat Keterangan Kelahiran</option>
                                <option value="Surat Keterangan Kematian" class="bg-app-base text-white">🕊️ Surat Keterangan Kematian</option>
                                <option value="Surat Keterangan Tidak Mampu" class="bg-app-base text-white">🤝 Surat Keterangan Tidak Mampu (SKTM)</option>
                                <option value="Pengantar Izin Keramaian" class="bg-app-base text-white">🎉 Pengantar Izin Keramaian / Acara</option>
                                <option value="Lainnya" class="bg-app-base text-white">📝 Keperluan Lainnya</option>
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-500 text-xs">
                                ▼
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="purpose" class="block text-xs font-extrabold uppercase tracking-wider text-slate-300 mb-2">
                            Maksud / Alasan Keperluan Pengajuan
                        </label>
                        <textarea id="purpose" name="purpose" rows="4" required
                            placeholder="Jelaskan keperluan pengajuan surat (Contoh: Untuk melengkapi berkas pendaftaran pekerjaan di PT XYZ)..."
                            class="w-full px-4 py-3.5 rounded-2xl bg-white/5 border border-white/10 text-white text-xs focus:outline-none focus:ring-2 focus:ring-brand-pink transition-all placeholder-slate-500 resize-none">{{ old('purpose') }}</textarea>
                    </div>

                    <div class="p-3.5 bg-brand-yellow/10 rounded-2xl border border-brand-yellow/20 text-xs text-amber-200 leading-relaxed font-medium">
                        💡 <span class="font-bold">Info:</span> Setelah disetujui Pengurus RT, nomor surat resmi otomatis terbit dan siap langsung dicetak atau diunduh PDF.
                    </div>

                    <button type="submit"
                        style="background: linear-gradient(135deg, #ec4899 0%, #facc15 100%) !important; color: #070a10 !important;"
                        class="w-full py-4 px-6 rounded-2xl font-black text-sm shadow-xl shadow-pink-500/25 hover:brightness-110 hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer flex items-center justify-center gap-2">
                        <span>Kirim Pengajuan Surat</span>
                        <span class="text-base">&rarr;</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Riwayat & Status Surat (7 cols) -->
        <div class="lg:col-span-7">
            <div class="bg-app-card rounded-3xl p-6 sm:p-7 border border-app-border shadow-xl">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-app-border">
                    <div>
                        <h2 class="text-base font-extrabold text-white">Riwayat Pengajuan Surat Saya</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Pantau status persetujuan dari Pengurus RT</p>
                    </div>
                    <span class="px-3 py-1 bg-white/5 text-slate-300 font-extrabold text-xs rounded-full border border-white/10">
                        Total: {{ $letters->count() }}
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse($letters as $letter)
                        <div class="p-5 rounded-2xl border border-app-border bg-white/5 hover:border-brand-pink/30 transition-all">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                <div class="font-extrabold text-white text-sm">
                                    {{ $letter->letter_type }}
                                </div>

                                <div>
                                    @if($letter->status === 'pending')
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-amber-500/15 text-amber-300 border border-amber-500/30">
                                            🟡 Pending
                                        </span>
                                    @elseif($letter->status === 'approved')
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                            🟢 Disetujui
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-rose-500/15 text-rose-300 border border-rose-500/30">
                                            🔴 Ditolak
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <p class="text-xs text-slate-300 leading-relaxed mb-3">
                                <strong class="text-white">Keperluan:</strong> {{ $letter->purpose }}
                            </p>

                            @if($letter->letter_number)
                                <div class="p-3.5 bg-emerald-500/10 border border-emerald-500/30 rounded-2xl text-xs text-emerald-300 font-medium mb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <span class="block text-[10px] uppercase font-extrabold text-emerald-400">Nomor Surat Resmi:</span>
                                        <span class="font-mono font-black text-white text-sm">{{ $letter->letter_number }}</span>
                                    </div>
                                    <a href="{{ route('admin.letters.print', $letter->id) }}"
                                        class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-black text-xs shadow-md transition flex items-center gap-1.5 self-start sm:self-auto">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        <span>Cetak Dokumen PDF</span>
                                    </a>
                                </div>
                            @endif

                            @if($letter->admin_note)
                                <div class="p-3.5 bg-white/5 border border-white/10 rounded-2xl text-xs text-slate-300 mb-3">
                                    <strong class="block text-[10px] uppercase font-bold text-brand-pink mb-0.5">Catatan Pengurus RT:</strong>
                                    {{ $letter->admin_note }}
                                </div>
                            @endif

                            <div class="text-[11px] text-slate-500 font-medium border-t border-app-border pt-2 flex items-center justify-between">
                                <span>Diajukan: {{ $letter->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-slate-500 text-xs">
                            Belum ada pengajuan surat pengantar.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
