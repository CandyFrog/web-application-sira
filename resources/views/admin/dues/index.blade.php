<x-app-layout title="Kas Iuran RT - SIRA">
    <div x-data="{
        batchModalOpen: false,
        singleModalOpen: false,
        lightboxOpen: false,
        lightboxSrc: '',
        openLightbox(src) { this.lightboxSrc = src; this.lightboxOpen = true; },
        closeLightbox() { this.lightboxOpen = false; this.lightboxSrc = ''; }
    }">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Manajemen Kas &amp; Iuran RT</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Catat pemasukan kas, terbitkan tagihan bulanan serentak, dan pantau transparansi.</p>
            </div>

            <div class="flex items-center gap-3">
                <button @click="singleModalOpen = true" class="px-5 py-3 rounded-2xl bg-app-card hover:bg-app-cardHover border border-app-border text-white font-extrabold text-xs shadow-md transition">
                    + Catat Iuran Satuan
                </button>
                <button @click="batchModalOpen = true" class="px-5 py-3 rounded-2xl bg-gradient-to-r from-brand-pink to-brand-yellow text-slate-950 font-black text-xs shadow-lg shadow-brand-pink/20 hover:brightness-110 transition">
                    ⚡ Terbitkan Tagihan Masal
                </button>
            </div>
        </div>

        <!-- Metric Summary Cards (Bento Style ala Gambar 4 & 5) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
            <div class="sira-card border sira-border rounded-3xl p-6 flex items-center justify-between shadow-xl">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Total Iuran Terkumpul (Lunas)</span>
                    <div class="text-3xl sm:text-4xl font-black text-emerald-400 mt-1">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Saldo masuk kas lingkungan RT 05</div>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-bold text-2xl"
                     style="background-color: rgba(52, 211, 153, 0.15); border: 1px solid rgba(52, 211, 153, 0.3); color: #34d399;">
                    💰
                </div>
            </div>

            <div class="sira-card border sira-border rounded-3xl p-6 flex items-center justify-between shadow-xl">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Tunggakan Iuran (Belum Bayar)</span>
                    <div class="text-3xl sm:text-4xl font-black text-amber-300 mt-1">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Perlu konfirmasi pembayaran warga</div>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-bold text-2xl"
                     style="background-color: rgba(250, 204, 21, 0.15); border: 1px solid rgba(250, 204, 21, 0.3); color: #facc15;">
                    ⏳
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="sira-card rounded-3xl p-5 border sira-border shadow-xl mb-6">
            <form method="GET" action="{{ route('admin.dues') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-5">
                    <label for="month_year" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-300 mb-1.5">Filter Bulan / Tahun</label>
                    <input type="text" id="month_year" name="month_year" value="{{ request('month_year') }}" placeholder="Contoh: Agustus 2026"
                        class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-400 placeholder-slate-400" style="background-color: #171f30;">
                </div>

                <div class="sm:col-span-5">
                    <label for="status" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-300 mb-1.5">Filter Status Pembayaran</label>
                    <select id="status" name="status" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-400" style="background-color: #171f30;">
                        <option value="" class="bg-slate-900 text-white">Semua Status Pembayaran</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }} class="bg-slate-900 text-white">🟢 Lunas</option>
                        <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }} class="bg-slate-900 text-white">🟡 Belum Dibayar</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-3 px-5 brand-gradient-btn text-slate-950 font-black text-xs rounded-2xl transition shadow-lg shadow-emerald-500/20">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Dues Table -->
        <div class="sira-card rounded-3xl p-6 border sira-border shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-app-border text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                            <th class="py-4 px-4">Warga &amp; NIK</th>
                            <th class="py-4 px-4">Bulan / Tahun</th>
                            <th class="py-4 px-4">Nominal</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-4">Tgl Bayar &amp; Bukti</th>
                            <th class="py-4 px-4 text-right">Aksi Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-app-border/60">
                        @forelse($dues as $due)
                            <tr class="hover:bg-white/5 transition">
                                <td class="py-4 px-4">
                                    <div class="font-extrabold text-white text-sm">{{ $due->user->name }}</div>
                                    <div class="font-mono text-brand-pink font-bold text-xs mt-0.5">{{ $due->user->nik }}</div>
                                </td>
                                <td class="py-4 px-4 font-bold text-slate-200">
                                    {{ $due->month_year }}
                                </td>
                                <td class="py-4 px-4 font-black text-white text-sm">
                                    Rp {{ number_format($due->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4">
                                    @if($due->status === 'paid')
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 inline-block">
                                            🟢 LUNAS
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-amber-500/15 text-amber-300 border border-amber-500/30 inline-block">
                                            🟡 BELUM BAYAR
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-300 max-w-xs">
                                    <div>{{ $due->payment_date ? $due->payment_date->format('d/m/Y H:i') : '-' }}</div>
                                    @if($due->payment_proof)
                                        <button type="button"
                                            @click="openLightbox('{{ asset('storage/' . $due->payment_proof) }}')"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-brand-pink font-bold text-xs hover:bg-brand-pink/10 transition mt-1 border border-brand-pink/20">
                                            <span>🖼️ Lihat Bukti Transfer</span>
                                        </button>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <form method="POST" action="{{ route('admin.dues.toggle', $due->id) }}">
                                        @csrf
                                        @if($due->status === 'unpaid')
                                            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-md transition">
                                                Tandai Lunas
                                            </button>
                                        @else
                                            <button type="submit" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 font-bold text-xs transition">
                                                Batalkan Lunas
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-500">
                                    Belum ada catatan iuran bulanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-app-border">
                {{ $dues->links() }}
            </div>
        </div>

        <!-- Batch Tagihan Modal -->
        <div x-show="batchModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(8, 11, 17, 0.85); backdrop-filter: blur(10px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="sira-card rounded-4xl max-w-md w-full p-6 sm:p-8 shadow-2xl border sira-border relative text-white"
                    @click.outside="batchModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="batchModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-400 hover:text-white flex items-center justify-center transition">✕</button>

                    <h3 class="text-lg font-black text-white mb-1">Terbitkan Tagihan Iuran Masal</h3>
                    <p class="text-xs text-slate-400 mb-4">Tagihan akan otomatis dibuat untuk seluruh warga terverifikasi aktif.</p>

                    <form method="POST" action="{{ route('admin.dues.generate') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Bulan &amp; Tahun Tagihan</label>
                            <input type="text" name="month_year" value="Agustus 2026" required placeholder="Contoh: September 2026" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Nominal Iuran (Rp)</label>
                            <input type="number" name="amount" value="50000" required min="1000" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        </div>

                        <div class="pt-3 flex justify-end gap-3">
                            <button type="button" @click="batchModalOpen = false" class="px-4 py-2.5 rounded-xl bg-white/10 text-slate-300 text-xs font-bold hover:bg-white/20 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl brand-gradient-btn text-slate-950 font-black text-xs shadow-lg shadow-pink-500/20 hover:scale-[1.01] transition">Terbitkan Tagihan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Single Input Modal -->
        <div x-show="singleModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(8, 11, 17, 0.85); backdrop-filter: blur(10px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="sira-card rounded-4xl max-w-md w-full p-6 sm:p-8 shadow-2xl border sira-border relative text-white"
                    @click.outside="singleModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="singleModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-400 hover:text-white flex items-center justify-center transition">✕</button>

                    <h3 class="text-lg font-black text-white mb-4">Catat Iuran Warga</h3>

                    <form method="POST" action="{{ route('admin.dues.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Pilih Warga</label>
                            <select name="user_id" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                                @foreach($verifiedWargas as $vw)
                                    <option value="{{ $vw->id }}" class="bg-slate-900 text-white">{{ $vw->name }} ({{ $vw->nik }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Bulan / Tahun</label>
                            <input type="text" name="month_year" value="Agustus 2026" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Nominal (Rp)</label>
                            <input type="number" name="amount" value="50000" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Status Pembayaran</label>
                            <select name="status" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                                <option value="paid" class="bg-slate-900 text-white">🟢 LUNAS (Sudah Bayar)</option>
                                <option value="unpaid" class="bg-slate-900 text-white">🟡 BELUM DIBAYAR</option>
                            </select>
                        </div>

                        <div class="pt-3 flex justify-end gap-3">
                            <button type="button" @click="singleModalOpen = false" class="px-4 py-2.5 rounded-xl bg-white/10 text-slate-300 text-xs font-bold hover:bg-white/20 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl brand-gradient-btn text-slate-950 font-black text-xs transition">Simpan Catatan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- LIGHTBOX MODAL (In-page photo popup ala Pengaduan Warga) -->
        <div
            x-show="lightboxOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            class="fixed inset-0 z-[70] flex items-center justify-center p-4"
            style="background: rgba(8, 11, 17, 0.92); backdrop-filter: blur(12px);"
            @click.self="closeLightbox()"
            @keydown.escape.window="closeLightbox()"
        >
            <button
                @click="closeLightbox()"
                class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xl font-bold transition border border-white/20"
                title="Tutup Bukti Transfer"
            >
                ✕
            </button>

            <div class="relative max-w-2xl max-h-[85vh] w-full flex flex-col items-center gap-3" @click.stop>
                <img :src="lightboxSrc" class="max-w-full max-h-[75vh] object-contain rounded-3xl shadow-2xl border border-white/15" alt="Bukti Transfer">
                <span class="text-slate-400 text-xs font-semibold">Foto Bukti Transfer Iuran Warga</span>
            </div>
        </div>

    </div>
</x-app-layout>
