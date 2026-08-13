<x-app-layout title="Manajemen Iuran Bulanan - SIRA">
    <div x-data="{ batchModalOpen: false, singleModalOpen: false }">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen Kas & Iuran Bulanan RT</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Catat, terbitkan tagihan bulanan, dan konfirmasi pembayaran iuran warga.</p>
            </div>

            <div class="flex items-center gap-3">
                <button @click="singleModalOpen = true" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-xs shadow-sm hover:bg-slate-50 transition">
                    + Catat Iuran Warga
                </button>
                <button @click="batchModalOpen = true" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-400 text-white font-bold text-xs shadow-md shadow-pink-500/20 hover:from-pink-600 transition">
                    ⚡ Terbitkan Tagihan Masal
                </button>
            </div>
        </div>

        <!-- Metric Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
            <div class="bg-emerald-50 border border-emerald-200 rounded-3xl p-6 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Total Iuran Terkumpul (Lunas)</span>
                    <div class="text-3xl font-extrabold text-emerald-900 mt-1">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-200 text-emerald-800 flex items-center justify-center font-bold text-xl">
                    💰
                </div>
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-3xl p-6 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Total Tunggakan Iuran (Belum Lunas)</span>
                    <div class="text-3xl font-extrabold text-amber-950 mt-1">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-200 text-amber-800 flex items-center justify-center font-bold text-xl">
                    ⏳
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm mb-8">
            <form method="GET" action="{{ route('admin.dues') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-5">
                    <label for="month_year" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Filter Bulan / Tahun</label>
                    <input type="text" id="month_year" name="month_year" value="{{ request('month_year') }}" placeholder="Contoh: Agustus 2026"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                </div>

                <div class="sm:col-span-5">
                    <label for="status" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Filter Status Pembayaran</label>
                    <select id="status" name="status" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                        <option value="">Semua Status Pembayaran</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas (Hijau Mint)</option>
                        <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar (Kuning Mentega)</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-2.5 px-4 bg-slate-800 text-white font-bold text-xs rounded-xl hover:bg-slate-900 transition">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Dues Table -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-4">Warga & NIK</th>
                            <th class="py-3 px-4">Bulan / Tahun</th>
                            <th class="py-3 px-4">Nominal</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Tgl Bayar & Bukti</th>
                            <th class="py-3 px-4 text-right">Aksi Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($dues as $due)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-800 text-sm">{{ $due->user->name }}</div>
                                    <div class="font-mono text-slate-400 text-[11px]">{{ $due->user->nik }}</div>
                                </td>
                                <td class="py-4 px-4 font-bold text-slate-700">
                                    {{ $due->month_year }}
                                </td>
                                <td class="py-4 px-4 font-extrabold text-slate-800">
                                    Rp {{ number_format($due->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4">
                                    @if($due->status === 'paid')
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-block">
                                            🟢 LUNAS
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200 inline-block">
                                            🟡 BELUM DIBAYAR
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-600 max-w-xs">
                                    <div>{{ $due->payment_date ? $due->payment_date->format('d/m/Y H:i') : '-' }}</div>
                                    @if($due->payment_proof)
                                        <a href="{{ asset('storage/' . $due->payment_proof) }}" target="_blank" class="text-pink-600 font-bold text-[11px] hover:underline block mt-0.5">
                                            🖼️ Lihat Bukti Transfer
                                        </a>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <form method="POST" action="{{ route('admin.dues.toggle', $due->id) }}">
                                        @csrf
                                        @if($due->status === 'unpaid')
                                            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] shadow-sm transition">
                                                Tandai Lunas
                                            </button>
                                        @else
                                            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] transition">
                                                Batalkan Lunas
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    Belum ada catatan iuran bulanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $dues->links() }}
            </div>
        </div>

        <!-- Batch Tagihan Modal -->
        <div x-show="batchModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-pink-100 relative" @click.outside="batchModalOpen = false">
                <button @click="batchModalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">✕</button>

                <h3 class="text-lg font-extrabold text-slate-800 mb-1">Terbitkan Tagihan Iuran Masal</h3>
                <p class="text-xs text-slate-500 mb-4">Tagihan akan otomatis dibuat untuk seluruh warga terverifikasi.</p>

                <form method="POST" action="{{ route('admin.dues.generate') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Bulan & Tahun Tagihan</label>
                        <input type="text" name="month_year" value="Agustus 2026" required placeholder="Contoh: September 2026" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nominal Iuran (Rp)</label>
                        <input type="number" name="amount" value="50000" required min="1000" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                    </div>

                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="batchModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-400 text-white text-xs font-bold">Terbitkan Tagihan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Single Input Modal -->
        <div x-show="singleModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-pink-100 relative" @click.outside="singleModalOpen = false">
                <button @click="singleModalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">✕</button>

                <h3 class="text-lg font-extrabold text-slate-800 mb-4">Catat Iuran Warga Manually</h3>

                <form method="POST" action="{{ route('admin.dues.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Pilih Warga</label>
                        <select name="user_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                            @foreach($verifiedWargas as $vw)
                                <option value="{{ $vw->id }}">{{ $vw->name }} ({{ $vw->nik }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Bulan / Tahun</label>
                        <input type="text" name="month_year" value="Agustus 2026" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" value="50000" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Status Pembayaran</label>
                        <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold">
                            <option value="paid">🟢 LUNAS (Sudah Bayar)</option>
                            <option value="unpaid">🟡 BELUM DIBAYAR</option>
                        </select>
                    </div>

                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="singleModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-800 text-white text-xs font-bold">Simpan Catatan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
