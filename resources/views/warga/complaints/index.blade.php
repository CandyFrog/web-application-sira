<x-app-layout title="Lapor Pengaduan - SIRA">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Laporan &amp; Feed Pengaduan Warga</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1 font-medium">Sampaikan keluhan fasilitas umum atau masalah lingkungan secara terbuka.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Form Lapor (5 cols) -->
        <div class="lg:col-span-5">
            <div class="bg-app-card rounded-3xl p-6 sm:p-7 border border-app-border shadow-xl lg:sticky lg:top-24" x-data="{ photoPreview: null, photoName: '' }">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-app-border">
                    <div class="w-10 h-10 rounded-2xl bg-brand-yellow/15 text-brand-yellow flex items-center justify-center text-lg font-bold">📢</div>
                    <div>
                        <h2 class="text-base font-extrabold text-white">Form Lapor Pengaduan Baru</h2>
                        <p class="text-[11px] text-slate-400">Deskripsi rinci &amp; foto bukti lokasi</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('warga.complaints.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label for="title" class="block text-xs font-extrabold uppercase tracking-wider text-slate-300 mb-2">Judul Masalah / Pengaduan</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                            placeholder="Contoh: Lampu Jalan Gang 2 Padam"
                            class="w-full px-4 py-3.5 rounded-2xl bg-white/5 border border-white/10 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-brand-yellow transition-all placeholder-slate-500 {{ $errors->has('title') ? 'border-rose-500 bg-rose-500/10' : '' }}">
                        @error('title') <p class="mt-1 text-xs text-rose-400 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-extrabold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Rinci &amp; Lokasi</label>
                        <textarea id="description" name="description" rows="4" required
                            placeholder="Jelaskan detail masalah, patokan lokasi rumah/tiang..."
                            class="w-full px-4 py-3.5 rounded-2xl bg-white/5 border border-white/10 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-brand-yellow transition-all resize-none placeholder-slate-500 {{ $errors->has('description') ? 'border-rose-500 bg-rose-500/10' : '' }}">{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-xs text-rose-400 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <!-- Photo Upload Zone -->
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-300 mb-2">Foto Bukti Lokasi (Opsional)</label>
                        <div class="relative rounded-2xl overflow-hidden border-2 border-dashed border-white/15 bg-white/5 transition-all duration-200 hover:border-brand-yellow/50"
                            :class="photoPreview ? 'border-brand-yellow bg-brand-yellow/10' : ''">
                            <input type="file" name="photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                @change="
                                    const file = $event.target.files[0];
                                    if(file){ 
                                        photoPreview = URL.createObjectURL(file);
                                        photoName = file.name;
                                    }
                                ">
                            
                            <div x-show="!photoPreview" class="p-8 flex flex-col items-center text-center gap-2">
                                <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-2xl">📷</div>
                                <div class="text-xs font-bold text-white">Klik atau drag foto di sini</div>
                                <div class="text-[10px] text-slate-400">Format: JPG, PNG, WEBP (Maks 3MB)</div>
                            </div>

                            <div x-show="photoPreview" x-cloak class="relative">
                                <img :src="photoPreview" class="w-full max-h-48 object-cover">
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/80 to-transparent p-3">
                                    <div class="text-white text-xs font-bold" x-text="photoName"></div>
                                    <div class="text-white/70 text-[10px]">Klik untuk mengganti foto</div>
                                </div>
                            </div>
                        </div>
                        @error('photo') <p class="mt-1 text-xs text-rose-400 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                        style="background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%) !important; color: #070a10 !important;"
                        class="w-full py-4 px-6 rounded-2xl font-black text-sm shadow-xl shadow-amber-500/20 hover:brightness-110 hover:scale-[1.01] active:scale-[0.99] transition-all duration-200 cursor-pointer flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>Kirim Laporan Pengaduan</span>
                        <span class="text-base">&rarr;</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Feed Section (7 cols) -->
        <div class="lg:col-span-7 space-y-8">
            
            <!-- My Complaints Section -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-extrabold text-white">Pengaduan Saya</h2>
                    <span class="px-3 py-1 bg-brand-pink/15 text-brand-pink text-xs font-extrabold rounded-full border border-brand-pink/30">{{ $myComplaints->count() }} laporan</span>
                </div>

                @if($myComplaints->isEmpty())
                    <div class="bg-app-card border border-app-border rounded-3xl p-8 text-center text-slate-500 text-xs">
                        Anda belum pernah mengajukan laporan pengaduan.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($myComplaints as $complaint)
                            <div class="bg-app-card border border-app-border rounded-3xl p-6 shadow-sm">
                                <div class="flex items-start justify-between gap-2 mb-3">
                                    <h3 class="font-extrabold text-white text-base">{{ $complaint->title }}</h3>
                                    @if($complaint->status === 'pending')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-500/15 text-amber-300 border border-amber-500/30 shrink-0">🟡 Pending</span>
                                    @elseif($complaint->status === 'process')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-sky-500/15 text-sky-300 border border-sky-500/30 shrink-0">🔵 Diproses</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 shrink-0">🟢 Selesai</span>
                                    @endif
                                </div>

                                <p class="text-xs text-slate-300 leading-relaxed mb-3">{{ $complaint->description }}</p>

                                @if($complaint->photo)
                                    <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Foto Bukti" class="w-full max-h-48 object-cover rounded-2xl border border-white/10 mb-3">
                                @endif

                                <!-- Progress Steps -->
                                <div class="grid grid-cols-3 gap-2 text-[10px] font-black text-center mb-3">
                                    <div class="py-2 px-2 rounded-xl {{ in_array($complaint->status, ['pending','process','resolved']) ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' : 'bg-white/5 text-slate-500' }}">
                                        1. Diterima RT
                                    </div>
                                    <div class="py-2 px-2 rounded-xl {{ in_array($complaint->status, ['process','resolved']) ? 'bg-sky-500/15 text-sky-300 border border-sky-500/30' : 'bg-white/5 text-slate-500' }}">
                                        2. Diproses
                                    </div>
                                    <div class="py-2 px-2 rounded-xl {{ $complaint->status === 'resolved' ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-white/5 text-slate-500' }}">
                                        3. Selesai
                                    </div>
                                </div>

                                @if($complaint->admin_response)
                                    <div class="p-3 bg-brand-pink/10 border border-brand-pink/20 rounded-2xl text-xs text-slate-200">
                                        <span class="font-bold text-brand-pink">Tanggapan RT:</span> {{ $complaint->admin_response }}
                                    </div>
                                @endif

                                <div class="text-[10px] text-slate-500 mt-2 font-medium">
                                    Dilaporkan: {{ $complaint->created_at->format('d M Y, H:i') }} WIB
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
                        <h2 class="text-base font-extrabold text-white">Feed Pengaduan Terkini Warga RT 05</h2>
                        <p class="text-xs text-slate-400">Transparansi penanganan lingkungan bersama</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($allComplaints as $complaint)
                        <div class="bg-app-card rounded-3xl p-6 border border-app-border shadow-sm">
                            <div class="flex items-center justify-between gap-3 pb-3 border-b border-app-border mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-2xl bg-gradient-to-tr from-brand-pink to-brand-yellow text-slate-950 font-black text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($complaint->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-extrabold text-white">{{ $complaint->user->name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $complaint->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                @if($complaint->status === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-500/15 text-amber-300 border border-amber-500/30">🟡 Pending</span>
                                @elseif($complaint->status === 'process')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-sky-500/15 text-sky-300 border border-sky-500/30">🔵 Diproses</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">🟢 Selesai</span>
                                @endif
                            </div>

                            <h3 class="font-extrabold text-white text-sm mb-1">{{ $complaint->title }}</h3>
                            <p class="text-xs text-slate-300 leading-relaxed mb-3">{{ $complaint->description }}</p>

                            @if($complaint->photo)
                                <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Foto Lokasi" class="w-full max-h-52 object-cover rounded-2xl border border-white/10 mb-3">
                            @endif

                            @if($complaint->admin_response)
                                <div class="mt-3 p-3 bg-brand-pink/10 border border-brand-pink/20 rounded-2xl text-xs text-slate-200">
                                    <span class="font-bold text-brand-pink">Tanggapan Pengurus RT:</span> {{ $complaint->admin_response }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="bg-app-card rounded-3xl p-8 text-center text-slate-500 text-xs border border-app-border">
                            Belum ada laporan pengaduan warga.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
