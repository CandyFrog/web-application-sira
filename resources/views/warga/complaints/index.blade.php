<x-app-layout title="Lapor Pengaduan Warga - SIRA">
    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Laporan & Feed Pengaduan Warga</h1>
        <p class="text-xs text-slate-500 mt-1 font-medium">Sampaikan keluhan fasilitas umum atau masalah lingkungan. Pantau semua penanganan secara transparan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Form Lapor (5 cols) -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-pink-100 shadow-sm lg:sticky lg:top-28" x-data="{ photoPreview: null, photoName: '' }">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center text-lg">📢</div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Form Lapor Pengaduan Baru</h2>
                        <p class="text-[11px] text-slate-400">Lengkapi deskripsi & foto bukti lokasi</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('warga.complaints.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Judul Masalah / Pengaduan</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                            placeholder="Contoh: Lampu Jalan Gang 2 Padam"
                            class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all {{ $errors->has('title') ? 'border-rose-400 bg-rose-50' : '' }}">
                        @error('title') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Deskripsi Rinci & Lokasi</label>
                        <textarea id="description" name="description" rows="4" required
                            placeholder="Jelaskan detail masalah, patokan lokasi, dan sejak kapan terjadi..."
                            class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all resize-none {{ $errors->has('description') ? 'border-rose-400 bg-rose-50' : '' }}">{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <!-- Photo Upload Zone -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Foto Bukti Lokasi (Opsional)</label>
                        <div class="relative rounded-2xl overflow-hidden border-2 border-dashed transition-all duration-200"
                            :class="photoPreview ? 'border-pink-300 bg-pink-50/30' : 'border-slate-300 bg-slate-50 hover:border-pink-300 hover:bg-pink-50/20'">
                            <input type="file" name="photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                @change="
                                    const file = $event.target.files[0];
                                    if(file){ 
                                        photoPreview = URL.createObjectURL(file);
                                        photoName = file.name;
                                    }
                                ">
                            
                            <div x-show="!photoPreview" class="p-8 flex flex-col items-center text-center gap-2">
                                <div class="w-12 h-12 rounded-2xl bg-slate-200 flex items-center justify-center text-2xl">📷</div>
                                <div class="text-sm font-bold text-slate-600">Klik atau drag & drop foto di sini</div>
                                <div class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP (Maks 3MB)</div>
                            </div>

                            <div x-show="photoPreview" x-cloak class="relative">
                                <img :src="photoPreview" class="w-full max-h-48 object-cover">
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/60 to-transparent p-3">
                                    <div class="text-white text-[11px] font-bold" x-text="photoName"></div>
                                    <div class="text-white/70 text-[10px]">Klik untuk mengganti foto</div>
                                </div>
                            </div>
                        </div>
                        @error('photo') <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                        class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-pink-500 to-rose-400 hover:from-pink-600 hover:to-rose-500 text-white font-bold text-sm shadow-lg shadow-pink-500/25 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Kirim Laporan Pengaduan
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Feed Section (7 cols) -->
        <div class="lg:col-span-7 space-y-8">
            
            <!-- My Complaints Section -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-800">Pengaduan Saya</h2>
                    <span class="px-3 py-1 bg-pink-100 text-pink-700 text-xs font-bold rounded-full border border-pink-200">{{ $myComplaints->count() }} laporan</span>
                </div>

                @if($myComplaints->isEmpty())
                    <div class="bg-white rounded-2xl p-8 border border-slate-200 text-center">
                        <div class="text-3xl mb-2">📭</div>
                        <p class="text-sm text-slate-500 font-medium">Anda belum pernah mengajukan pengaduan.</p>
                        <p class="text-xs text-slate-400 mt-1">Gunakan form di sebelah kiri untuk melaporkan masalah lingkungan.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($myComplaints as $complaint)
                            <div class="bg-white rounded-2xl p-5 border {{ $complaint->status === 'resolved' ? 'border-emerald-200' : ($complaint->status === 'process' ? 'border-sky-200' : 'border-amber-200') }} shadow-sm">
                                <div class="flex items-start justify-between gap-2 mb-3">
                                    <h3 class="font-bold text-slate-800 text-sm">{{ $complaint->title }}</h3>
                                    @if($complaint->status === 'pending')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-900 border border-amber-200 shrink-0">🟡 Pending</span>
                                    @elseif($complaint->status === 'process')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-sky-100 text-sky-800 border border-sky-200 shrink-0">🔵 Diproses</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0">🟢 Selesai</span>
                                    @endif
                                </div>

                                <p class="text-xs text-slate-600 leading-relaxed mb-3">{{ $complaint->description }}</p>

                                @if($complaint->photo)
                                    <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Foto Bukti" class="w-full max-h-40 object-cover rounded-xl border border-slate-100 mb-3">
                                @endif

                                <!-- Progress Steps -->
                                <div class="grid grid-cols-3 gap-1.5 text-[10px] font-bold text-center mb-2">
                                    <div class="py-1.5 px-2 rounded-lg {{ in_array($complaint->status, ['pending','process','resolved']) ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-400' }}">
                                        1. Diterima RT
                                    </div>
                                    <div class="py-1.5 px-2 rounded-lg {{ in_array($complaint->status, ['process','resolved']) ? 'bg-sky-100 text-sky-900' : 'bg-slate-100 text-slate-400' }}">
                                        2. Diproses
                                    </div>
                                    <div class="py-1.5 px-2 rounded-lg {{ $complaint->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-400' }}">
                                        3. Selesai
                                    </div>
                                </div>

                                @if($complaint->admin_response)
                                    <div class="p-3 bg-pink-50 border border-pink-100 rounded-xl text-xs text-pink-900">
                                        <span class="font-bold text-pink-700">Tanggapan RT:</span> {{ $complaint->admin_response }}
                                    </div>
                                @endif

                                <div class="text-[10px] text-slate-400 mt-2 font-medium">
                                    Dilaporkan {{ $complaint->created_at->format('d M Y, H:i') }} WIB ({{ $complaint->created_at->diffForHumans() }})
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Public Feed Section -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Feed Pengaduan Terkini Warga RT</h2>
                        <p class="text-[11px] text-slate-500">Transparansi penanganan masalah lingkungan bersama</p>
                    </div>
                </div>

                <div class="space-y-5">
                    @forelse($allComplaints as $complaint)
                        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-pink-500 to-amber-400 text-white font-extrabold text-sm flex items-center justify-center shadow-sm shrink-0">
                                        {{ strtoupper(substr($complaint->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-slate-800">{{ $complaint->user->name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $complaint->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                @if($complaint->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200 self-start sm:self-auto">🟡 Pending</span>
                                @elseif($complaint->status === 'process')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 border border-sky-200 self-start sm:self-auto">🔵 Diproses RT</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 self-start sm:self-auto">🟢 Selesai</span>
                                @endif
                            </div>

                            <h3 class="font-bold text-slate-800 text-base mb-1.5">{{ $complaint->title }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed mb-3">{{ $complaint->description }}</p>

                            @if($complaint->photo)
                                <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Foto Lokasi" class="w-full max-h-56 object-cover rounded-2xl border border-slate-100 mb-4">
                            @endif

                            <!-- Process Timeline -->
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Progres Penanganan RT:</div>
                                <div class="grid grid-cols-3 gap-2 text-[10px] font-bold text-center">
                                    <div class="py-2 px-1 rounded-xl {{ in_array($complaint->status, ['pending','process','resolved']) ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-slate-100 text-slate-400' }}">
                                        ① Diterima
                                    </div>
                                    <div class="py-2 px-1 rounded-xl {{ in_array($complaint->status, ['process','resolved']) ? 'bg-sky-100 text-sky-900 border border-sky-200' : 'bg-slate-100 text-slate-400' }}">
                                        ② Diproses
                                    </div>
                                    <div class="py-2 px-1 rounded-xl {{ $complaint->status === 'resolved' ? 'bg-emerald-100 text-emerald-900 border border-emerald-200' : 'bg-slate-100 text-slate-400' }}">
                                        ③ Selesai
                                    </div>
                                </div>

                                @if($complaint->admin_response)
                                    <div class="mt-3 pt-3 border-t border-slate-200 text-xs text-slate-700">
                                        <span class="font-bold text-pink-700">Tanggapan Pengurus RT:</span> {{ $complaint->admin_response }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 text-slate-400">
                            <div class="text-4xl mb-3">🌿</div>
                            <p class="text-sm font-medium">Belum ada laporan pengaduan di lingkungan RT.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
