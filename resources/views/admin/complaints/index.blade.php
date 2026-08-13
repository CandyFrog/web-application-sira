<x-app-layout title="Manajemen Pengaduan Warga - SIRA">
    <div x-data="{ statusModalOpen: false, activeComplaint: {} }">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen Laporan Pengaduan Warga</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Tindak lanjuti pengaduan lingkungan, perbarui status, dan kirimkan tanggapan resmi.</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm mb-8">
            <form method="GET" action="{{ route('admin.complaints') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-10">
                    <label for="status" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Filter Status Pengaduan</label>
                    <select id="status" name="status" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                        <option value="">Semua Status Pengaduan</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending / Menunggu (Kuning Mentega)</option>
                        <option value="process" {{ request('status') === 'process' ? 'selected' : '' }}>Sedang Diproses (Biru Langit)</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Selesai / Ditindaklanjuti (Hijau Mint)</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-2.5 px-4 bg-slate-800 text-white font-bold text-xs rounded-xl hover:bg-slate-900 transition">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Complaints Table -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-4">Warga & Waktu</th>
                            <th class="py-3 px-4">Judul & Deskripsi Pengaduan</th>
                            <th class="py-3 px-4">Foto Bukti</th>
                            <th class="py-3 px-4">Badge Status</th>
                            <th class="py-3 px-4">Tanggapan RT</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($complaints as $complaint)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-800 text-sm">{{ $complaint->user->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-medium">{{ $complaint->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="py-4 px-4 text-slate-600 max-w-xs">
                                    <div class="font-bold text-slate-800 mb-0.5">{{ $complaint->title }}</div>
                                    <div class="line-clamp-2 text-slate-500">{{ $complaint->description }}</div>
                                </td>
                                <td class="py-4 px-4">
                                    @if($complaint->photo)
                                        <a href="{{ asset('storage/' . $complaint->photo) }}" target="_blank" class="block w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:scale-105 transition">
                                            <img src="{{ asset('storage/' . $complaint->photo) }}" class="w-full h-full object-cover">
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-[11px]">Tanpa Foto</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($complaint->status === 'pending')
                                        <!-- Soft Yellow Butter Badge -->
                                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-900 border border-amber-200 inline-block shadow-sm">
                                            🟡 Pending
                                        </span>
                                    @elseif($complaint->status === 'process')
                                        <!-- Soft Sky Blue Badge -->
                                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-800 border border-sky-200 inline-block shadow-sm">
                                            🔵 Diproses
                                        </span>
                                    @else
                                        <!-- Soft Mint Green Badge -->
                                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-block shadow-sm">
                                            🟢 Selesai
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-600 max-w-xs">
                                    {{ $complaint->admin_response ?? '-' }}
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <button @click="statusModalOpen = true; activeComplaint = {{ $complaint->toJson() }}"
                                        class="px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-[11px] shadow-sm transition">
                                        Update Status
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    Belum ada laporan pengaduan warga.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $complaints->links() }}
            </div>
        </div>

        <!-- Status Update Modal -->
        <div x-show="statusModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-pink-100 relative" @click.outside="statusModalOpen = false">
                <button @click="statusModalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600">✕</button>

                <h3 class="text-lg font-extrabold text-slate-800 mb-1">Update Status Pengaduan</h3>
                <p class="text-xs text-slate-500 mb-4" x-text="activeComplaint.title"></p>

                <form method="POST" :action="'/admin/complaints/' + activeComplaint.id + '/status'" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Pilih Status Penanganan</label>
                        <select name="status" :value="activeComplaint.status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-pink-400">
                            <option value="pending">🟡 Pending (Menunggu Ditindaklanjuti)</option>
                            <option value="process">🔵 Diproses (Sedang Dikerjakan Pertugas RT)</option>
                            <option value="resolved">🟢 Selesai (Sudah Tuntas Ditindaklanjuti)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tanggapan / Catatan Tindak Lanjut RT</label>
                        <textarea name="admin_response" rows="3" :value="activeComplaint.admin_response" placeholder="Tuliskan tindak lanjut atau tanggapan resmi dari RT..."
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400"></textarea>
                    </div>

                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="statusModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-400 text-white text-xs font-bold shadow-md">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
