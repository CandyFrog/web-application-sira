<x-app-layout title="Pengajuan Surat Pengantar - SIRA">
    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Pengajuan Surat Pengantar Online</h1>
        <p class="text-xs text-slate-500 mt-1 font-medium">Buat surat pengantar resmi RT/RW secara praktis tanpa perlu tatap muka langsung.</p>
    </div>

    <!-- Main 2-Column Desktop Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Form Pengajuan Surat (5 cols) -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-pink-100 shadow-sm relative">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-lg">
                        ✍️
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Form Pengajuan Surat</h2>
                        <p class="text-[11px] text-slate-400">Isi detail jenis dan keperluan pengantar</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('warga.letters.store') }}" class="space-y-5">
                    @csrf

                    <!-- Dropdown Jenis Surat dengan Icon/Kategori -->
                    <div>
                        <label for="letter_type" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                            Jenis Surat Pengantar
                        </label>
                        <div class="relative">
                            <select id="letter_type" name="letter_type" required
                                class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all appearance-none cursor-pointer">
                                <option value="" disabled selected>-- Pilih Jenis Surat --</option>
                                <option value="Pengantar KTP">📄 Pengantar Pembuatan / Perpanjangan KTP</option>
                                <option value="Pengantar SKCK">🛡️ Pengantar Surat Keterangan Catatan Kepolisian (SKCK)</option>
                                <option value="Surat Keterangan Domisili">🏠 Surat Keterangan Domisili Tempat Tinggal</option>
                                <option value="Surat Keterangan Kelahiran">👶 Surat Keterangan Kelahiran</option>
                                <option value="Surat Keterangan Kematian">🕊️ Surat Keterangan Kematian</option>
                                <option value="Surat Keterangan Tidak Mampu">🤝 Surat Keterangan Tidak Mampu (SKTM)</option>
                                <option value="Pengantar Izin Keramaian">🎉 Pengantar Izin Keramaian / Acara</option>
                                <option value="Lainnya">📝 Keperluan Lainnya</option>
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                ▼
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Alasan / Keperluan -->
                    <div>
                        <label for="purpose" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                            Maksud / Alasan Keperluan Pengajuan
                        </label>
                        <textarea id="purpose" name="purpose" rows="4" required
                            placeholder="Jelaskan secara singkat keperluan pembuatan surat ini (Contoh: Untuk melengkapi berkas pendaftaran pekerjaan di PT XYZ)..."
                            class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all">{{ old('purpose') }}</textarea>
                    </div>

                    <div class="p-3.5 bg-amber-50 rounded-2xl border border-amber-200/80 text-[11px] text-amber-900 leading-relaxed font-medium">
                        💡 <span class="font-bold">Info:</span> Setelah disetujui Pengurus RT, nomor surat resmi akan otomatis diterbitkan dan Surat Pengantar siap diunduh/dicetak.
                    </div>

                    <button type="submit"
                        class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-pink-500 to-rose-400 hover:from-pink-600 hover:to-rose-500 text-white font-bold text-sm shadow-lg shadow-pink-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                        Kirim Pengajuan Surat
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Riwayat & Status Surat (7 cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Riwayat Pengajuan Surat Saya</h2>
                        <p class="text-[11px] text-slate-400">Pantau status persetujuan dari Pengurus RT</p>
                    </div>
                    <span class="px-3 py-1 bg-slate-100 text-slate-600 font-bold text-xs rounded-full">
                        Total: {{ $letters->count() }} Surat
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse($letters as $letter)
                        <div class="p-5 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:border-pink-200 hover:shadow-md transition-all">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                <div class="font-bold text-slate-800 text-sm flex items-center gap-2">
                                    <span>{{ $letter->letter_type }}</span>
                                </div>

                                <div>
                                    @if($letter->status === 'pending')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            🟡 Pending (Menunggu Verifikasi RT)
                                        </span>
                                    @elseif($letter->status === 'approved')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            🟢 Disetujui
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                            🔴 Ditolak
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                <strong class="text-slate-700">Keperluan:</strong> {{ $letter->purpose }}
                            </p>

                            @if($letter->letter_number)
                                <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-900 font-medium mb-3 flex items-center justify-between">
                                    <div>
                                        <span class="block text-[10px] uppercase font-bold text-emerald-700">Nomor Surat Resmi Diterbitkan:</span>
                                        <span class="font-mono font-bold">{{ $letter->letter_number }}</span>
                                    </div>
                                    <span class="text-[11px] text-emerald-600 font-semibold">TGL: {{ $letter->processed_at ? $letter->processed_at->format('d/m/Y') : '' }}</span>
                                </div>
                            @endif

                            @if($letter->admin_note)
                                <div class="p-3 bg-slate-100 rounded-xl text-xs text-slate-700 mb-3">
                                    <strong class="block text-[10px] uppercase font-bold text-slate-500 mb-0.5">Catatan Pengurus RT:</strong>
                                    {{ $letter->admin_note }}
                                </div>
                            @endif

                            <div class="text-[11px] text-slate-400 font-medium flex items-center justify-between border-t border-slate-100 pt-2">
                                <span>Diajukan pada: {{ $letter->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-slate-400 text-xs">
                            Belum ada pengajuan surat pengantar.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
