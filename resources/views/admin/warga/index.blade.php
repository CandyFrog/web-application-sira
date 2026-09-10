<x-app-layout title="Data Warga - SIRA">
    <div x-data="{ createModalOpen: false, editModalOpen: false, activeWarga: {} }">
        
        <!-- Page Header & Action Bar -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Manajemen Data Warga</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Kelola database kependudukan warga RT 05 / RW 02 Kelurahan Mandiri.</p>
            </div>

            <button @click="createModalOpen = true" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-brand-pink to-brand-yellow text-slate-950 font-black text-xs shadow-lg shadow-brand-pink/20 hover:scale-[1.01] hover:brightness-110 transition flex items-center justify-center gap-2 self-start md:self-auto">
                <span>+ Tambah Data Warga</span>
            </button>
        </div>

        <!-- Filter & Search Bar -->
        <div class="sira-card rounded-3xl p-5 border sira-border shadow-xl mb-6">
            <form method="GET" action="{{ route('admin.warga') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-6">
                    <label for="search" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-300 mb-1.5">Cari Warga (Nama / NIK / Email / Alamat)</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ketik nama atau 16 digit NIK..."
                        class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-pink-500 placeholder-slate-400" style="background-color: #171f30;">
                </div>

                <div class="sm:col-span-4">
                    <label for="status" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-300 mb-1.5">Filter Status Verifikasi</label>
                    <select id="status" name="status" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        <option value="" class="bg-slate-900 text-white">Semua Status Warga</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }} class="bg-slate-900 text-white">🟢 Terverifikasi (Aktif)</option>
                        <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }} class="bg-slate-900 text-white">🟡 Belum Terverifikasi (Pending)</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="w-full py-3 px-5 brand-gradient-btn text-slate-950 font-black text-xs rounded-2xl transition shadow-lg shadow-pink-500/20">
                        Filter Data
                    </button>
                </div>
            </form>
        </div>

        <!-- Warga Table (Customer list style ala Gambar 4) -->
        <div class="sira-card rounded-3xl p-6 border sira-border shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-app-border text-slate-400 font-extrabold uppercase tracking-wider text-[10px]">
                            <th class="py-4 px-4">NIK &amp; Nama Warga</th>
                            <th class="py-4 px-4">Kontak (Email / No. HP)</th>
                            <th class="py-4 px-4">Alamat Rumah</th>
                            <th class="py-4 px-4">Status Akun</th>
                            <th class="py-4 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-app-border/60">
                        @forelse($wargas as $warga)
                            <tr class="hover:bg-white/5 transition">
                                <td class="py-4 px-4">
                                    <div class="font-extrabold text-white text-sm">{{ $warga->name }}</div>
                                    <div class="font-mono text-brand-pink font-bold text-xs mt-0.5">{{ $warga->nik }}</div>
                                </td>
                                <td class="py-4 px-4 text-slate-300">
                                    <div class="font-medium">{{ $warga->email }}</div>
                                    <div class="text-[11px] text-slate-400 font-medium mt-0.5">{{ $warga->phone }}</div>
                                </td>
                                <td class="py-4 px-4 text-slate-300 max-w-xs font-medium">
                                    {{ $warga->address }}
                                </td>
                                <td class="py-4 px-4">
                                    @if($warga->is_verified)
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 inline-block">
                                            🟢 Terverifikasi
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-black bg-amber-500/15 text-amber-300 border border-amber-500/30 inline-block">
                                            🟡 Menunggu Verifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if(!$warga->is_verified)
                                            <form method="POST" action="{{ route('admin.warga.verify', $warga->id) }}">
                                                @csrf
                                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-500 text-white font-extrabold text-xs hover:bg-emerald-600 transition shadow-sm">
                                                    Verifikasi
                                                </button>
                                            </form>
                                        @endif

                                        <button @click="editModalOpen = true; activeWarga = {{ $warga->toJson() }}"
                                            class="px-3.5 py-2 rounded-xl bg-white/10 text-slate-200 font-extrabold text-xs hover:bg-white/20 transition">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('admin.warga.destroy', $warga->id) }}" onsubmit="return confirm('Hapus data warga {{ $warga->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-500/20 text-rose-300 border border-rose-500/30 font-bold text-xs hover:bg-rose-500/30 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-500">
                                    Tidak ada data warga ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-app-border">
                {{ $wargas->links() }}
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="createModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(8, 11, 17, 0.85); backdrop-filter: blur(10px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="sira-card rounded-4xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border sira-border relative text-white"
                    @click.outside="createModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="createModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-400 hover:text-white flex items-center justify-center transition">✕</button>

                    <h3 class="text-xl font-black text-white mb-4">Tambah Data Warga Baru</h3>

                    <form method="POST" action="{{ route('admin.warga.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">NIK (16 Digit)</label>
                            <input type="text" name="nik" required maxlength="16" pattern="[0-9]{16}" placeholder="317101..." class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" required placeholder="Nama Warga" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Email</label>
                                <input type="email" name="email" required placeholder="email@warga.id" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">No. HP / WA</label>
                                <input type="text" name="phone" required placeholder="0812..." class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Alamat Rumah</label>
                            <input type="text" name="address" required placeholder="Jl. Mawar No..." class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Kata Sandi Akun</label>
                            <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs focus:ring-2 focus:ring-pink-500" style="background-color: #171f30;">
                        </div>

                        <div class="pt-3 flex justify-end gap-3">
                            <button type="button" @click="createModalOpen = false" class="px-5 py-3 rounded-xl bg-white/10 text-slate-300 text-xs font-bold hover:bg-white/20 transition">Batal</button>
                            <button type="submit" class="px-6 py-3 rounded-xl brand-gradient-btn text-slate-950 font-black text-xs shadow-lg shadow-pink-500/20 hover:scale-[1.01] transition">Simpan Warga</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="editModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            style="background: rgba(8, 11, 17, 0.85); backdrop-filter: blur(10px);"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100">
            <div class="min-h-full w-full flex items-center justify-center py-4">
                <div class="sira-card rounded-4xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border sira-border relative text-white"
                    @click.outside="editModalOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    @click.stop>
                    <button @click="editModalOpen = false" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-400 hover:text-white flex items-center justify-center transition">✕</button>

                    <h3 class="text-xl font-black text-white mb-4">Edit Data Warga</h3>

                    <form method="POST" :action="'/admin/warga/' + activeWarga.id" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">NIK (16 Digit)</label>
                            <input type="text" name="nik" :value="activeWarga.nik" required maxlength="16" class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs" style="background-color: #171f30;">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" :value="activeWarga.name" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs" style="background-color: #171f30;">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Email</label>
                                <input type="email" name="email" :value="activeWarga.email" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs" style="background-color: #171f30;">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">No. HP / WA</label>
                                <input type="text" name="phone" :value="activeWarga.phone" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs" style="background-color: #171f30;">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-200 mb-1.5">Alamat Rumah</label>
                            <input type="text" name="address" :value="activeWarga.address" required class="w-full px-4 py-3 rounded-2xl border border-slate-700 text-white text-xs" style="background-color: #171f30;">
                        </div>
                        <div class="flex items-center gap-2.5 pt-1">
                            <input type="checkbox" id="is_verified" name="is_verified" value="1" :checked="activeWarga.is_verified" class="w-4 h-4 rounded text-pink-500 focus:ring-pink-500 bg-slate-800 border-slate-700">
                            <label for="is_verified" class="text-xs font-bold text-slate-200">Status Terverifikasi (Aktif)</label>
                        </div>

                        <div class="pt-3 flex justify-end gap-3">
                            <button type="button" @click="editModalOpen = false" class="px-5 py-3 rounded-xl bg-white/10 text-slate-300 text-xs font-bold hover:bg-white/20 transition">Batal</button>
                            <button type="submit" class="px-6 py-3 rounded-xl brand-gradient-btn text-slate-950 font-black text-xs shadow-lg shadow-pink-500/20 hover:scale-[1.01] transition">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
