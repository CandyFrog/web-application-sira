<x-app-layout title="Manajemen Data Warga - SIRA">
    <div x-data="{ createModalOpen: false, editModalOpen: false, activeWarga: {} }">
        
        <!-- Page Header & Action Bar -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen Data Warga RT</h1>
                <p class="text-xs text-slate-500 mt-1 font-medium">Kelola database kependudukan warga RT 05 / RW 02 secara terpusat.</p>
            </div>

            <button @click="createModalOpen = true" class="px-5 py-3 rounded-2xl bg-gradient-to-r from-pink-500 to-rose-400 text-white font-bold text-xs shadow-lg shadow-pink-500/20 hover:from-pink-600 transition flex items-center justify-center gap-2">
                <span>+ Tambah Data Warga</span>
            </button>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm mb-8">
            <form method="GET" action="{{ route('admin.warga') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-6">
                    <label for="search" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Cari Warga (Nama / NIK / Email / Alamat)</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci pencarian..."
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                </div>

                <div class="sm:col-span-4">
                    <label for="status" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Filter Status Verifikasi</label>
                    <select id="status" name="status" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-pink-400">
                        <option value="">Semua Status Warga</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Terverifikasi (Aktif)</option>
                        <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }}>Belum Terverifikasi (Pending)</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-2.5 px-4 bg-slate-800 text-white font-bold text-xs rounded-xl hover:bg-slate-900 transition">
                        Filter Data
                    </button>
                </div>
            </form>
        </div>

        <!-- Warga Table -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-4">NIK & Nama Warga</th>
                            <th class="py-3 px-4">Email & No. HP</th>
                            <th class="py-3 px-4">Alamat Rumah</th>
                            <th class="py-3 px-4">Status Akun</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($wargas as $warga)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-800 text-sm">{{ $warga->name }}</div>
                                    <div class="font-mono text-pink-600 font-bold text-[11px]">{{ $warga->nik }}</div>
                                </td>
                                <td class="py-4 px-4 text-slate-600">
                                    <div>{{ $warga->email }}</div>
                                    <div class="text-[11px] text-slate-400 font-medium">{{ $warga->phone }}</div>
                                </td>
                                <td class="py-4 px-4 text-slate-600 max-w-xs">
                                    {{ $warga->address }}
                                </td>
                                <td class="py-4 px-4">
                                    @if($warga->is_verified)
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-block">
                                            🟢 Terverifikasi
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200 inline-block">
                                            🟡 Belum Verifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if(!$warga->is_verified)
                                            <form method="POST" action="{{ route('admin.warga.verify', $warga->id) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-500 text-white font-bold text-[11px] hover:bg-emerald-600 transition">
                                                    Verifikasi
                                                </button>
                                            </form>
                                        @endif

                                        <button @click="editModalOpen = true; activeWarga = {{ $warga->toJson() }}"
                                            class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-[11px] hover:bg-slate-200 transition">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('admin.warga.destroy', $warga->id) }}" onsubmit="return confirm('Hapus data warga {{ $warga->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-100 text-rose-700 font-bold text-[11px] hover:bg-rose-200 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">
                                    Tidak ada data warga ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $wargas->links() }}
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="createModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <!-- Centering wrapper -->
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-pink-100 relative"
                    @click.outside="createModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="createModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">✕</button>

                    <h3 class="text-lg font-extrabold text-slate-800 mb-4">Tambah Data Warga Baru</h3>

                    <form method="POST" action="{{ route('admin.warga.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">NIK (16 Digit)</label>
                            <input type="text" name="nik" required maxlength="16" pattern="[0-9]{16}" placeholder="317101..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-pink-400">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" required placeholder="Nama Warga" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-pink-400">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Email</label>
                                <input type="email" name="email" required placeholder="email@warga.id" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-pink-400">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">No. HP / WA</label>
                                <input type="text" name="phone" required placeholder="0812..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-pink-400">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Alamat Rumah</label>
                            <input type="text" name="address" required placeholder="Jl. Mawar No..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-pink-400">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Kata Sandi Akun</label>
                            <input type="password" name="password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-pink-400">
                        </div>

                        <div class="pt-2 flex justify-end gap-3">
                            <button type="button" @click="createModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-pink-500 to-rose-400 text-white text-xs font-bold hover:from-pink-600 transition">Simpan Warga</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="editModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <!-- Centering wrapper -->
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-pink-100 relative"
                    @click.outside="editModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="editModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">✕</button>

                    <h3 class="text-lg font-extrabold text-slate-800 mb-4">Edit Data Warga</h3>

                    <form method="POST" :action="'/admin/warga/' + activeWarga.id" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">NIK (16 Digit)</label>
                            <input type="text" name="nik" :value="activeWarga.nik" required maxlength="16" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" :value="activeWarga.name" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Email</label>
                                <input type="email" name="email" :value="activeWarga.email" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">No. HP / WA</label>
                                <input type="text" name="phone" :value="activeWarga.phone" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Alamat Rumah</label>
                            <input type="text" name="address" :value="activeWarga.address" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="is_verified" name="is_verified" value="1" :checked="activeWarga.is_verified" class="w-4 h-4 rounded text-pink-500">
                            <label for="is_verified" class="text-xs font-bold text-slate-700">Status Terverifikasi (Aktif)</label>
                        </div>

                        <div class="pt-2 flex justify-end gap-3">
                            <button type="button" @click="editModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
