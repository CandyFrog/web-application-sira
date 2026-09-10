<x-app-layout title="Iuran Bulanan - SIRA">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Tagihan &amp; Riwayat Iuran Bulanan</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Pantau status iuran kebersihan &amp; keamanan RT secara transparan.</p>
    </div>

    <!-- Payment info header box -->
    <div class="bg-app-card border border-app-border rounded-3xl p-6 sm:p-7 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-xl relative overflow-hidden">
        <div>
            <span class="px-3 py-1 bg-brand-yellow/15 text-brand-yellow border border-brand-yellow/30 rounded-full text-xs font-black uppercase tracking-wider">
                Informasi Rekening Kas RT 05
            </span>
            <h2 class="text-2xl font-black text-white mt-3">Nominal Iuran: Rp 50.000 / Bulan</h2>
            <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-xl">
                Alokasi: armada sampah lingkungan, lampu jalan, ronda malam pos keamanan, dan kas sosial warga.
            </p>
        </div>

        <div class="bg-white/5 rounded-2xl p-4 border border-white/10 text-xs space-y-1 shrink-0">
            <div class="font-extrabold text-brand-yellow text-xs uppercase tracking-wider">Transfer Bank Mandiri:</div>
            <div class="font-mono text-base font-black text-white tracking-wider">123-00-998877-66</div>
            <div class="text-[11px] text-slate-400 font-medium">a.n. Kas RT 05 RW 02 Mandiri</div>
        </div>
    </div>

    <!-- Dues History Table Card -->
    <div class="bg-app-card rounded-3xl p-6 border border-app-border shadow-xl"
         x-data="{
             uploadModalOpen: false,
             selectedDue: null,
             selectedDueMonth: '',
             lightboxOpen: false,
             lightboxSrc: '',
             openLightbox(src) { this.lightboxSrc = src; this.lightboxOpen = true; },
             closeLightbox() { this.lightboxOpen = false; this.lightboxSrc = ''; }
         }">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-app-border">
            <div>
                <h2 class="text-base font-extrabold text-white">Daftar Tagihan Iuran Saya</h2>
                <p class="text-xs text-slate-400 mt-0.5">Catatan iuran bulanan dari masa ke masa</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-app-border text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                        <th class="py-4 px-4">Bulan / Tahun</th>
                        <th class="py-4 px-4">Nominal</th>
                        <th class="py-4 px-4">Status Pembayaran</th>
                        <th class="py-4 px-4">Tanggal Bayar</th>
                        <th class="py-4 px-4">Bukti Transfer</th>
                        <th class="py-4 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-app-border/60">
                    @forelse($dues as $due)
                        <tr class="hover:bg-white/5 transition">
                            <td class="py-4 px-4 font-extrabold text-white text-sm">
                                {{ $due->month_year }}
                            </td>
                            <td class="py-4 px-4 font-black text-white">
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
                            <td class="py-4 px-4 text-slate-300 font-medium">
                                {{ $due->payment_date ? $due->payment_date->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-4 px-4 text-slate-400 max-w-xs">
                                <div>{{ $due->notes ?? '-' }}</div>
                                @if($due->payment_proof)
                                    <button type="button"
                                        @click="openLightbox('{{ asset('storage/' . $due->payment_proof) }}')"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-brand-pink font-bold text-xs hover:bg-brand-pink/10 transition mt-1 border border-brand-pink/20">
                                        <span>🖼️ Lihat Bukti Transfer</span>
                                    </button>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                @if($due->status === 'unpaid')
                                    <button @click="uploadModalOpen = true; selectedDue = {{ $due->id }}; selectedDueMonth = '{{ $due->month_year }}'"
                                        class="px-4 py-2 rounded-xl bg-brand-yellow hover:bg-brand-yellowHover text-slate-950 font-black text-xs shadow-md transition">
                                        Upload Bukti / Bayar &rarr;
                                    </button>
                                @else
                                    <span class="text-emerald-400 font-black text-xs">Terverifikasi ✓</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                Belum ada tagihan iuran yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Upload Proof Modal -->
        <div x-show="uploadModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(8, 11, 17, 0.85); backdrop-filter: blur(10px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="bg-app-card rounded-4xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-app-border relative text-white"
                    @click.outside="uploadModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="uploadModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-400 hover:text-white flex items-center justify-center transition">✕</button>

                    <h3 class="text-lg font-black text-white mb-1">Konfirmasi Pembayaran Iuran</h3>
                    <p class="text-xs text-brand-yellow mb-4">Tagihan Bulan: <strong x-text="selectedDueMonth"></strong></p>

                    <form method="POST" :action="'/warga/dues/' + selectedDue + '/pay'" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Unggah Foto Bukti Transfer</label>
                            <input type="file" name="payment_proof" accept="image/*" required
                                class="w-full px-4 py-3 rounded-2xl bg-white/5 border border-white/10 text-white text-xs file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-brand-yellow file:text-slate-950 hover:file:bg-brand-yellowHover cursor-pointer">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">Catatan Pembayaran (Opsional)</label>
                            <textarea name="notes" rows="2" placeholder="Contoh: Ditransfer dari rekening Mandiri an. Budi..."
                                class="w-full px-4 py-3 rounded-2xl bg-white/5 border border-white/10 text-white text-xs focus:ring-2 focus:ring-brand-yellow resize-none"></textarea>
                        </div>

                        <div class="pt-3 flex justify-end gap-3">
                            <button type="button" @click="uploadModalOpen = false" class="px-4 py-2.5 rounded-xl bg-white/10 text-slate-300 text-xs font-bold hover:bg-white/20 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-brand-pink to-brand-yellow text-slate-950 font-black text-xs shadow-lg shadow-brand-pink/20 hover:scale-[1.01] transition">Kirim Bukti Bayar</button>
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
