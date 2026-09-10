<x-app-layout title="Surat Pengantar - SIRA">
    <div x-data="{ rejectModalOpen: false, activeLetterId: null, activeWargaName: '' }">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Manajemen Surat Pengantar</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Verifikasi, setujui, tolak, dan cetak dokumen resmi Surat Pengantar warga RT 05.</p>
            </div>
        </div>

        <!-- Filter Bar (SaaS Card Style ala Gambar 4 & 5) -->
        <div class="sira-card rounded-3xl p-5 border sira-border shadow-xl mb-6">
            <form method="GET" action="{{ route('admin.letters') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-5">
                    <label for="status" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-300 mb-1.5">Filter Status Pengajuan</label>
                    <select id="status" name="status" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        <option value="" class="bg-slate-900 text-white">Semua Status Pengajuan</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }} class="bg-slate-900 text-white">🟡 Pending (Menunggu Verifikasi)</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }} class="bg-slate-900 text-white">🟢 Disetujui (Siap Cetak)</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }} class="bg-slate-900 text-white">🔴 Ditolak</option>
                    </select>
                </div>

                <div class="sm:col-span-5">
                    <label for="type" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-300 mb-1.5">Filter Jenis Surat</label>
                    <select id="type" name="type" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        <option value="" class="bg-slate-900 text-white">Semua Jenis Surat</option>
                        <option value="Pengantar KTP" {{ request('type') === 'Pengantar KTP' ? 'selected' : '' }} class="bg-slate-900 text-white">Pengantar KTP</option>
                        <option value="Pengantar SKCK" {{ request('type') === 'Pengantar SKCK' ? 'selected' : '' }} class="bg-slate-900 text-white">Pengantar SKCK</option>
                        <option value="Surat Keterangan Domisili" {{ request('type') === 'Surat Keterangan Domisili' ? 'selected' : '' }} class="bg-slate-900 text-white">Keterangan Domisili</option>
                        <option value="Surat Keterangan Kelahiran" {{ request('type') === 'Surat Keterangan Kelahiran' ? 'selected' : '' }} class="bg-slate-900 text-white">Keterangan Kelahiran</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-3 px-5 brand-gradient-btn text-slate-950 font-black text-xs rounded-2xl hover:brightness-110 shadow-lg shadow-pink-500/20 transition">
                        Filter Data
                    </button>
                </div>
            </form>
        </div>

        <!-- Table Card (Customer List Style ala Gambar 4 & 5) -->
        <div class="sira-card rounded-3xl p-6 border sira-border shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-app-border text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                            <th class="py-4 px-4">Warga &amp; NIK</th>
                            <th class="py-4 px-4">Jenis Surat</th>
                            <th class="py-4 px-4">Maksud / Keperluan</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-4">No. Surat &amp; Catatan</th>
                            <th class="py-4 px-4 text-right">Aksi &amp; Cetak</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-app-border/60">
                        @forelse($letters as $letter)
                            <tr class="hover:bg-white/5 transition">
                                <td class="py-4 px-4">
                                    <div class="font-extrabold text-white text-sm">{{ $letter->user->name }}</div>
                                    <div class="font-mono text-brand-pink font-bold text-[11px] mt-0.5">{{ $letter->user->nik }}</div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-bold text-brand-yellow bg-brand-yellow/10 px-3 py-1 rounded-xl border border-brand-yellow/20 inline-block text-xs">
                                        {{ $letter->letter_type }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-slate-300 max-w-xs">
                                    <div class="line-clamp-2 font-medium">{{ $letter->purpose }}</div>
                                    <div class="text-[10px] text-slate-500 mt-1">Tgl: {{ $letter->created_at->format('d/m/Y H:i') }} WIB</div>
                                </td>
                                <td class="py-4 px-4">
                                    @if($letter->status === 'pending')
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-amber-500/15 text-amber-300 border border-amber-500/30 inline-block">
                                            🟡 Pending
                                        </span>
                                    @elseif($letter->status === 'approved')
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 inline-block">
                                            🟢 Disetujui
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-rose-500/15 text-rose-300 border border-rose-500/30 inline-block">
                                            🔴 Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-300 max-w-xs">
                                    @if($letter->letter_number)
                                        <div class="font-mono font-black text-emerald-400 text-xs">{{ $letter->letter_number }}</div>
                                    @endif
                                    @if($letter->admin_note)
                                        <div class="text-[11px] text-slate-400 italic mt-1">{{ $letter->admin_note }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($letter->status === 'pending')
                                            <!-- Approve Button -->
                                            <form method="POST" action="{{ route('admin.letters.approve', $letter->id) }}">
                                                @csrf
                                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs shadow-md transition">
                                                    Setujui
                                                </button>
                                            </form>

                                            <!-- Reject Button with Modal -->
                                            <button @click="rejectModalOpen = true; activeLetterId = {{ $letter->id }}; activeWargaName = '{{ $letter->user->name }}'"
                                                class="px-3.5 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/30 font-bold text-xs transition">
                                                Tolak
                                            </button>
                                        @endif

                                        @if($letter->status === 'approved')
                                            <!-- Printable PDF Button (Direct in-page, no target _blank) -->
                                            <a href="{{ route('admin.letters.print', $letter->id) }}"
                                                class="px-4 py-2 rounded-xl bg-gradient-to-r from-brand-pink to-rose-500 hover:brightness-110 text-white font-black text-xs shadow-lg shadow-brand-pink/25 transition flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                <span>Cetak PDF</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-500">
                                    Belum ada berkas pengajuan surat warga.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-app-border">
                {{ $letters->links() }}
            </div>
        </div>

        <!-- Reject Modal -->
        <div x-show="rejectModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(8, 11, 17, 0.85); backdrop-filter: blur(10px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="sira-card rounded-4xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-rose-500/40 relative text-white"
                    @click.outside="rejectModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="rejectModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-400 hover:text-white flex items-center justify-center transition">✕</button>

                    <h3 class="text-lg font-extrabold text-white mb-1">Tolak Pengajuan Surat</h3>
                    <p class="text-xs text-slate-300 mb-4">Warga: <strong class="text-pink-400" x-text="activeWargaName"></strong></p>

                    <form method="POST" :action="'/admin/letters/' + activeLetterId + '/reject'" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-2">Alasan Penolakan Surat</label>
                            <textarea name="admin_note" rows="3" required placeholder="Tuliskan catatan revisi/alasan penolakan..."
                                class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs focus:outline-none focus:ring-2 focus:ring-rose-500 resize-none" style="background-color: #171f30;"></textarea>
                        </div>

                        <div class="pt-2 flex justify-end gap-3">
                            <button type="button" @click="rejectModalOpen = false" class="px-4 py-2.5 rounded-xl bg-white/10 text-slate-300 text-xs font-bold hover:bg-white/20 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-xs font-black hover:bg-rose-700 shadow-md transition">Konfirmasi Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
