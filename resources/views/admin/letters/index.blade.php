<x-app-layout title="Manajemen Surat Pengantar - SIRA">
    <div x-data="{ rejectModalOpen: false, activeLetterId: null, activeWargaName: '' }">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen Pengajuan Surat Pengantar</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Verifikasi, setujui, tolak, dan cetak dokumen resmi Surat Pengantar warga.</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm mb-8">
            <form method="GET" action="{{ route('admin.letters') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-5">
                    <label for="status" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Filter Status Surat</label>
                    <select id="status" name="status" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                        <option value="">Semua Status Pengajuan</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending (Kuning Mentega)</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui (Hijau Mint)</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak (Merah Rose)</option>
                    </select>
                </div>

                <div class="sm:col-span-5">
                    <label for="type" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Filter Jenis Surat</label>
                    <select id="type" name="type" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                        <option value="">Semua Jenis Surat</option>
                        <option value="Pengantar KTP" {{ request('type') === 'Pengantar KTP' ? 'selected' : '' }}>Pengantar KTP</option>
                        <option value="Pengantar SKCK" {{ request('type') === 'Pengantar SKCK' ? 'selected' : '' }}>Pengantar SKCK</option>
                        <option value="Surat Keterangan Domisili" {{ request('type') === 'Surat Keterangan Domisili' ? 'selected' : '' }}>Keterangan Domisili</option>
                        <option value="Surat Keterangan Kelahiran" {{ request('type') === 'Surat Keterangan Kelahiran' ? 'selected' : '' }}>Keterangan Kelahiran</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-2.5 px-4 bg-slate-800 text-white font-bold text-xs rounded-xl hover:bg-slate-900 transition">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Letters Table -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-4">Warga & NIK</th>
                            <th class="py-3 px-4">Jenis Surat</th>
                            <th class="py-3 px-4">Maksud / Keperluan</th>
                            <th class="py-3 px-4">Status Badge</th>
                            <th class="py-3 px-4">No. Surat / Catatan</th>
                            <th class="py-3 px-4 text-right">Aksi & Print</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($letters as $letter)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-800 text-sm">{{ $letter->user->name }}</div>
                                    <div class="font-mono text-slate-400 text-[11px]">{{ $letter->user->nik }}</div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-bold text-pink-600 bg-pink-50 px-2.5 py-1 rounded-lg border border-pink-100 inline-block">
                                        {{ $letter->letter_type }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-slate-600 max-w-xs">
                                    <div class="line-clamp-2">{{ $letter->purpose }}</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">Tgl: {{ $letter->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="py-4 px-4">
                                    @if($letter->status === 'pending')
                                        <!-- Yellow Butter Badge -->
                                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-900 border border-amber-200/90 inline-block shadow-sm">
                                            🟡 Pending
                                        </span>
                                    @elseif($letter->status === 'approved')
                                        <!-- Mint Green Badge -->
                                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200/90 inline-block shadow-sm">
                                            🟢 Disetujui
                                        </span>
                                    @else
                                        <!-- Soft Rose Red Badge -->
                                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800 border border-rose-200/90 inline-block shadow-sm">
                                            🔴 Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-600 max-w-xs">
                                    @if($letter->letter_number)
                                        <div class="font-mono font-bold text-emerald-700 text-[11px]">{{ $letter->letter_number }}</div>
                                    @endif
                                    @if($letter->admin_note)
                                        <div class="text-[11px] text-slate-500 italic mt-0.5">{{ $letter->admin_note }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($letter->status === 'pending')
                                            <!-- Approve Button -->
                                            <form method="POST" action="{{ route('admin.letters.approve', $letter->id) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] shadow-sm transition">
                                                    Setujui
                                                </button>
                                            </form>

                                            <!-- Reject Button with Modal -->
                                            <button @click="rejectModalOpen = true; activeLetterId = {{ $letter->id }}; activeWargaName = '{{ $letter->user->name }}'"
                                                class="px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 font-bold text-[11px] transition">
                                                Tolak
                                            </button>
                                        @endif

                                        @if($letter->status === 'approved')
                                            <!-- Printable PDF Button -->
                                            <a href="{{ route('admin.letters.print', $letter->id) }}"
                                                class="px-3.5 py-1.5 rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold text-[11px] shadow-md shadow-pink-500/20 transition flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                                <span>Cetak PDF</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    Belum ada berkas pengajuan surat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $letters->links() }}
            </div>
        </div>

        <!-- Reject Modal -->
        <div x-show="rejectModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <!-- Centering wrapper -->
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-rose-100 relative"
                    @click.outside="rejectModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="rejectModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">✕</button>

                    <h3 class="text-lg font-extrabold text-slate-800 mb-1">Tolak Pengajuan Surat</h3>
                    <p class="text-xs text-slate-500 mb-4">Warga: <strong class="text-pink-600" x-text="activeWargaName"></strong></p>

                    <form method="POST" :action="'/admin/letters/' + activeLetterId + '/reject'" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alasan Penolakan Surat</label>
                            <textarea name="admin_note" rows="3" required placeholder="Contoh: Dokumen KK pendukung belum lengkap / data NIK tidak cocok..."
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-rose-400"></textarea>
                        </div>

                        <div class="pt-2 flex justify-end gap-3">
                            <button type="button" @click="rejectModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 shadow-md transition">Konfirmasi Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
