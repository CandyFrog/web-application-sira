<x-app-layout title="Kas & Iuran Bulanan Saya - SIRA">
    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Tagihan & Riwayat Iuran Bulanan</h1>
        <p class="text-xs text-slate-500 mt-1 font-medium">Pantau status iuran kebersihan & keamanan RT secara transparan.</p>
    </div>

    <!-- Payment info header box -->
    <div class="bg-gradient-to-r from-amber-200 via-amber-100 to-yellow-100 rounded-3xl p-6 sm:p-8 border border-amber-300/80 mb-8 text-amber-950 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <span class="px-3 py-1 bg-amber-300/60 rounded-full text-xs font-extrabold uppercase tracking-wider">
                Informasi Pembayaran Iuran RT 05
            </span>
            <h2 class="text-xl font-extrabold mt-2">Nominal Iuran Rutin: Rp 50.000 / Bulan</h2>
            <p class="text-xs text-amber-900 mt-1">
                Digunakan untuk kebersihan sampah lingkungan, penerangan jalan umum, dan dana kas sosial RT.
            </p>
        </div>

        <div class="bg-white/80 backdrop-blur rounded-2xl p-4 border border-amber-300 text-xs space-y-1 shrink-0 font-medium">
            <div class="font-bold text-amber-900">Transfer Bank Mandiri RT 05:</div>
            <div class="font-mono text-sm font-extrabold text-slate-800">123-00-998877-66</div>
            <div class="text-[11px] text-slate-500">a.n. Kas RT 05 RW 02 Mandiri</div>
        </div>
    </div>

    <!-- Dues History & Status List -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm" x-data="{ uploadModalOpen: false, selectedDue: null, selectedDueMonth: '' }">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-800">Daftar Tagihan Iuran Saya</h2>
                <p class="text-[11px] text-slate-400">Catatan pembayaran dari bulan ke bulan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4">Bulan / Tahun</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Status Pembayaran</th>
                        <th class="py-3 px-4">Tanggal Bayar</th>
                        <th class="py-3 px-4">Catatan / Bukti</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dues as $due)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-4 font-bold text-slate-800 text-sm">
                                {{ $due->month_year }}
                            </td>
                            <td class="py-4 px-4 font-extrabold text-slate-700">
                                Rp {{ number_format($due->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4">
                                @if($due->status === 'paid')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-block">
                                        🟢 LUNAS
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 inline-block">
                                        🟡 BELUM DIBAYAR
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-500 font-medium">
                                {{ $due->payment_date ? $due->payment_date->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-4 px-4 text-slate-500 max-w-xs">
                                <div>{{ $due->notes ?? '-' }}</div>
                                @if($due->payment_proof)
                                    <a href="{{ asset('storage/' . $due->payment_proof) }}" target="_blank" class="text-pink-600 underline font-bold text-[11px] hover:text-pink-700 block mt-1">
                                        🖼️ Lihat Bukti Transfer
                                    </a>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                @if($due->status === 'unpaid')
                                    <button @click="uploadModalOpen = true; selectedDue = {{ $due->id }}; selectedDueMonth = '{{ $due->month_year }}'"
                                        class="px-4 py-2 rounded-xl bg-amber-300 hover:bg-amber-400 text-amber-950 font-bold text-xs shadow-sm transition">
                                        Upload Bukti / Bayar
                                    </button>
                                @else
                                    <span class="text-emerald-600 font-bold text-xs">Terverifikasi ✓</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Belum ada tagihan iuran yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Upload Proof Modal -->
        <div x-show="uploadModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-pink-100 relative" @click.outside="uploadModalOpen = false">
                <button @click="uploadModalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">✕</button>

                <h3 class="text-lg font-extrabold text-slate-800 mb-1">Unggah Bukti Pembayaran</h3>
                <p class="text-xs text-slate-500 mb-6">Tagihan Bulan: <strong class="text-pink-600" x-text="selectedDueMonth"></strong> (Rp 50.000)</p>

                <form method="POST" :action="'/warga/dues/' + selectedDue + '/pay'" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Foto / Screenshot Bukti Transfer</label>
                        <input type="file" name="payment_proof" required accept="image/*"
                            class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Catatan (Optional)</label>
                        <input type="text" name="notes" placeholder="Contoh: Transfer via BCA a.n Budi"
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                    </div>

                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="uploadModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-400 text-white text-xs font-bold hover:from-pink-600 hover:to-rose-500 shadow-md">
                            Simpan & Kirim
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
