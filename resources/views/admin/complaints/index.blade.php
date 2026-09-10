<x-app-layout title="Pengaduan Warga - SIRA">
    <div x-data="{
        statusModalOpen: false,
        activeComplaint: {},
        lightboxOpen: false,
        lightboxSrc: '',
        openLightbox(src) { this.lightboxSrc = src; this.lightboxOpen = true; },
        closeLightbox() { this.lightboxOpen = false; this.lightboxSrc = ''; }
    }">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Manajemen Laporan Pengaduan</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Tindak lanjuti laporan lingkungan warga, perbarui status penanganan, dan berikan tanggapan resmi.</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="sira-card rounded-3xl p-5 border sira-border shadow-xl mb-6">
            <form method="GET" action="{{ route('admin.complaints') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-10">
                    <label for="status" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-300 mb-1.5">Filter Status Penanganan</label>
                    <select id="status" name="status" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-amber-400" style="background-color: #171f30;">
                        <option value="" class="bg-slate-900 text-white">Semua Status Pengaduan</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }} class="bg-slate-900 text-white">🟡 Pending (Menunggu Ditindaklanjuti)</option>
                        <option value="process" {{ request('status') === 'process' ? 'selected' : '' }} class="bg-slate-900 text-white">🔵 Sedang Diproses Petugas RT</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }} class="bg-slate-900 text-white">🟢 Selesai / Tuntas Ditangani</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-3 px-5 brand-gradient-btn text-slate-950 font-black text-xs rounded-2xl hover:brightness-110 shadow-lg shadow-amber-500/20 transition">
                        Filter Data
                    </button>
                </div>
            </form>
        </div>

        <!-- Complaints Table (Ala Gambar 4 & 5) -->
        <div class="sira-card rounded-3xl p-6 border sira-border shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-app-border text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                            <th class="py-4 px-4">Warga &amp; Waktu</th>
                            <th class="py-4 px-4">Judul &amp; Deskripsi Pengaduan</th>
                            <th class="py-4 px-4">Foto Bukti</th>
                            <th class="py-4 px-4">Badge Status</th>
                            <th class="py-4 px-4">Tanggapan RT</th>
                            <th class="py-4 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-app-border/60">
                        @forelse($complaints as $complaint)
                            <tr class="hover:bg-white/5 transition">
                                <td class="py-4 px-4">
                                    <div class="font-extrabold text-white text-sm">{{ $complaint->user->name }}</div>
                                    <div class="text-[11px] text-slate-400 font-medium mt-0.5">{{ $complaint->created_at->format('d/m/Y H:i') }} WIB</div>
                                </td>
                                <td class="py-4 px-4 text-slate-300 max-w-xs">
                                    <div class="font-extrabold text-white text-sm mb-1">{{ $complaint->title }}</div>
                                    <div class="line-clamp-2 text-slate-400 text-xs">{{ $complaint->description }}</div>
                                </td>
                                <td class="py-4 px-4">
                                    @if($complaint->photo)
                                        <button
                                            type="button"
                                            @click="openLightbox('{{ asset('storage/' . $complaint->photo) }}')"
                                            class="block w-12 h-12 rounded-2xl overflow-hidden border border-white/20 shadow-md hover:scale-105 hover:border-brand-yellow transition cursor-zoom-in"
                                            title="Klik untuk melihat foto in-page"
                                        >
                                            <img src="{{ asset('storage/' . $complaint->photo) }}" class="w-full h-full object-cover" alt="Foto bukti">
                                        </button>
                                    @else
                                        <span class="text-slate-500 text-[11px]">Tanpa Foto</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($complaint->status === 'pending')
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-amber-500/15 text-amber-300 border border-amber-500/30 inline-block">
                                            🟡 Pending
                                        </span>
                                    @elseif($complaint->status === 'process')
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-sky-500/15 text-sky-300 border border-sky-500/30 inline-block">
                                            🔵 Diproses
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 inline-block">
                                            🟢 Selesai
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-300 max-w-xs">
                                    <div class="text-xs">{{ $complaint->admin_response ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <button @click="statusModalOpen = true; activeComplaint = {{ $complaint->toJson() }}"
                                        class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white font-extrabold text-xs shadow-md transition">
                                        Update Status
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-500">
                                    Belum ada laporan pengaduan warga.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-app-border">
                {{ $complaints->links() }}
            </div>
        </div>

        <!-- LIGHTBOX MODAL (In-page photo popup) -->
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
            >
                ✕
            </button>

            <div class="relative max-w-3xl max-h-[85vh] w-full flex flex-col items-center gap-3" @click.stop>
                <img :src="lightboxSrc" class="max-w-full max-h-[75vh] object-contain rounded-3xl shadow-2xl border border-white/15" alt="Foto bukti">
                <span class="text-slate-400 text-xs font-semibold">Foto Bukti Pengaduan Warga Lingkungan</span>
            </div>
        </div>

        <!-- STATUS UPDATE MODAL -->
        <div
            x-show="statusModalOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(8, 11, 17, 0.85); backdrop-filter: blur(10px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
        >
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div
                    class="sira-card rounded-4xl max-w-md w-full p-6 sm:p-8 shadow-2xl border sira-border relative text-white"
                    @click.outside="statusModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop
                >
                    <button @click="statusModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-400 hover:text-white flex items-center justify-center transition">✕</button>

                    <h3 class="text-lg font-black text-white mb-1">Update Status Pengaduan</h3>
                    <p class="text-xs text-amber-300 mb-4" x-text="activeComplaint.title"></p>

                    <form method="POST" :action="'/admin/complaints/' + activeComplaint.id + '/status'" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-2">Pilih Status Penanganan</label>
                            <select name="status" :value="activeComplaint.status" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:ring-2 focus:ring-amber-400" style="background-color: #171f30;">
                                <option value="pending" class="bg-slate-900 text-white">🟡 Pending (Menunggu Tindak Lanjut)</option>
                                <option value="process" class="bg-slate-900 text-white">🔵 Diproses (Sedang Ditangani RT)</option>
                                <option value="resolved" class="bg-slate-900 text-white">🟢 Selesai (Tuntas Ditangani)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-2">Tanggapan / Catatan Tindak Lanjut RT</label>
                            <textarea name="admin_response" rows="3" :value="activeComplaint.admin_response" placeholder="Tuliskan catatan tindak lanjut resmi..."
                                class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs focus:outline-none focus:ring-2 focus:ring-amber-400 resize-none" style="background-color: #171f30;"></textarea>
                        </div>

                        <div class="pt-2 flex justify-end gap-3">
                            <button type="button" @click="statusModalOpen = false" class="px-4 py-2.5 rounded-xl bg-white/10 text-slate-300 text-xs font-bold hover:bg-white/20 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl brand-gradient-btn text-slate-950 text-xs font-black shadow-lg shadow-pink-500/20 hover:brightness-110 transition">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
