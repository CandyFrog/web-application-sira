<x-guest-layout title="Pendaftaran Warga Baru - SIRA RT/RW">
    
    <div class="w-full max-w-5xl my-6 rounded-[2.2rem] overflow-hidden shadow-2xl flex flex-col lg:flex-row"
         style="background: rgba(13,18,28,0.95); border:1px solid rgba(30,34,50,0.8); box-shadow: 0 32px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(236,72,153,0.08);">
        
        <!-- Left Column: Artwork Banner Card -->
        <div class="lg:w-[38%] relative p-8 sm:p-10 flex flex-col justify-between overflow-hidden min-h-[280px] lg:min-h-[600px]"
             style="background: linear-gradient(145deg, #1a0a28 0%, #200e3a 45%, #110c24 100%);">
            
            <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(236,72,153,0.25);border-radius:9999px;filter:blur(60px);"></div>
            <div style="position:absolute;bottom:-60px;left:-40px;width:220px;height:220px;background:rgba(250,204,21,0.15);border-radius:9999px;filter:blur(70px);"></div>
            <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:300px;height:150px;background:rgba(236,72,153,0.08);border-radius:9999px;filter:blur(50px);"></div>

            <!-- Top Pill -->
            <div class="relative z-10 flex items-center justify-between">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-extrabold tracking-widest uppercase"
                     style="background:rgba(0,0,0,0.35);border:1px solid rgba(255,255,255,0.12);backdrop-filter:blur(8px);">
                    <span style="color:#facc15;">SIRA</span>
                    <span style="color:rgba(255,255,255,0.4);">•</span>
                    <span style="color:#f1f5f9;">Registrasi Warga</span>
                </div>
                <div style="width:8px;height:8px;border-radius:9999px;background:#4ade80;box-shadow:0 0 0 3px rgba(74,222,128,0.25);" class="animate-pulse"></div>
            </div>

            <!-- Middle Text -->
            <div class="relative z-10 py-6 flex-1 flex flex-col justify-center">
                <div class="text-[11px] font-extrabold uppercase tracking-widest mb-3" style="color:rgba(236,72,153,0.8);">Bergabung Sekarang</div>
                <h2 class="text-2xl sm:text-3xl font-black leading-tight mb-4 text-white" style="text-shadow: 0 2px 20px rgba(236,72,153,0.3);">
                    Warga RT 05<br>/ RW 02<br>Kelurahan Mandiri
                </h2>
                <p class="text-sm leading-relaxed font-medium" style="color:rgba(255,255,255,0.65);">
                    Daftarkan diri Anda sesuai dokumen KTP untuk mendapatkan akses penuh layanan digital RT.
                </p>

                <div class="mt-6 space-y-2">
                    @foreach(['📄 Surat Pengantar Digital Otomatis', '💰 Transparansi Kas & Iuran RT', '📢 Lapor Pengaduan Warga Langsung'] as $feat)
                    <div class="flex items-center gap-2.5 text-xs font-bold" style="color:rgba(255,255,255,0.8);">
                        <span style="color:#facc15; font-size:15px; line-height:1;">✓</span>
                        <span>{{ $feat }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Bottom Pill -->
            <div class="relative z-10 rounded-2xl p-4 flex items-center justify-between text-xs"
                 style="background:rgba(0,0,0,0.35);border:1px solid rgba(255,255,255,0.1);backdrop-filter:blur(8px);">
                <div>
                    <div class="text-[9px] uppercase font-extrabold tracking-widest mb-0.5" style="color:rgba(236,72,153,0.7);">Verifikasi Resmi</div>
                    <div class="font-extrabold text-white text-sm">Oleh Pengurus RT 05</div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold"
                      style="background:rgba(250,204,21,0.15);color:#facc15;border:1px solid rgba(250,204,21,0.3);">
                    🔒 Aman &amp; Terenkripsi
                </span>
            </div>
        </div>

        <!-- Right Column: Form Register -->
        <div class="flex-1 p-7 sm:p-10 lg:p-12 flex flex-col justify-between" style="background:transparent;">
            <div>
                
                <!-- Form Header -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-black uppercase tracking-widest text-amber-400">
                            Pendaftaran Akun
                        </span>
                        <a href="{{ route('login') }}" class="text-xs font-black text-pink-400 hover:text-pink-300 hover:underline flex items-center gap-1">
                            <span>Sudah Ada Akun? Masuk</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Create Account</h2>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1 font-medium">Lengkapi data diri Anda sesuai dokumen resmi kependudukan</p>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-4 rounded-2xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs font-bold">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4"
                      x-data="{
                          pwd: '',
                          pwdConfirm: '',
                          get isMismatch() {
                              return this.pwd.length > 0 && this.pwdConfirm.length > 0 && this.pwd !== this.pwdConfirm;
                          },
                          get isMatching() {
                              return this.pwd.length > 0 && this.pwdConfirm.length > 0 && this.pwd === this.pwdConfirm;
                          }
                      }">
                    @csrf

                    <div>
                        <label for="nik" class="block text-[10px] font-extrabold uppercase tracking-wider mb-2 flex justify-between" style="color:#94a3b8;">
                            <span>Nomor Induk Kependudukan (NIK)</span>
                            <span style="color:#facc15;">16 Digit Angka</span>
                        </label>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required maxlength="16" pattern="[0-9]{16}"
                            placeholder="Contoh: 3171012345670001"
                            class="auth-input w-full px-4 py-3.5 rounded-2xl text-sm font-mono font-bold transition-all {{ $errors->has('nik') ? 'border-rose-500' : '' }}"
                            style="background-color:#0f1625;border:1.5px solid {{ $errors->has('nik') ? '#f43f5e' : '#1e2638' }};color:#ffffff;">
                        @error('nik')
                            <p class="mt-1 text-xs text-rose-400 font-bold flex items-center gap-1">
                                <span>⚠️</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-[10px] font-extrabold uppercase tracking-wider mb-2" style="color:#94a3b8;">
                            Nama Lengkap (Sesuai KTP)
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            placeholder="Contoh: Ahmad Subagyo"
                            class="auth-input w-full px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all {{ $errors->has('name') ? 'border-rose-500' : '' }}"
                            style="background-color:#0f1625;border:1.5px solid {{ $errors->has('name') ? '#f43f5e' : '#1e2638' }};color:#ffffff;">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-400 font-bold flex items-center gap-1">
                                <span>⚠️</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="email" class="block text-[10px] font-extrabold uppercase tracking-wider mb-2" style="color:#94a3b8;">
                                Alamat Email
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                placeholder="nama@email.com"
                                class="auth-input w-full px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all {{ $errors->has('email') ? 'border-rose-500' : '' }}"
                                style="background-color:#0f1625;border:1.5px solid {{ $errors->has('email') ? '#f43f5e' : '#1e2638' }};color:#ffffff;">
                            @error('email')
                                <p class="mt-1 text-xs text-rose-400 font-bold flex items-center gap-1">
                                    <span>⚠️</span> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-[10px] font-extrabold uppercase tracking-wider mb-2" style="color:#94a3b8;">
                                No. HP / WhatsApp
                            </label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                                placeholder="081234567890"
                                class="auth-input w-full px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all {{ $errors->has('phone') ? 'border-rose-500' : '' }}"
                                style="background-color:#0f1625;border:1.5px solid {{ $errors->has('phone') ? '#f43f5e' : '#1e2638' }};color:#ffffff;">
                            @error('phone')
                                <p class="mt-1 text-xs text-rose-400 font-bold flex items-center gap-1">
                                    <span>⚠️</span> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-[10px] font-extrabold uppercase tracking-wider mb-2" style="color:#94a3b8;">
                            Alamat Domisili / Blok &amp; No. Rumah
                        </label>
                        <textarea id="address" name="address" rows="2" required
                            placeholder="Contoh: Jl. Mawar Indah No. 14, RT 05 / RW 02"
                            class="auth-input w-full px-4 py-2.5 rounded-2xl text-sm font-semibold transition-all resize-none {{ $errors->has('address') ? 'border-rose-500' : '' }}"
                            style="background-color:#0f1625;border:1.5px solid {{ $errors->has('address') ? '#f43f5e' : '#1e2638' }};color:#ffffff;">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-xs text-rose-400 font-bold flex items-center gap-1">
                                <span>⚠️</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="password" class="block text-[10px] font-extrabold uppercase tracking-wider mb-2" style="color:#94a3b8;">
                                Kata Sandi
                            </label>
                            <input type="password" id="password" name="password" required
                                x-model="pwd"
                                placeholder="••••••••"
                                class="auth-input w-full px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all"
                                style="background-color:#0f1625;border:1.5px solid #1e2638;color:#ffffff;">
                            @error('password')
                                <p class="mt-1 text-xs text-rose-400 font-bold flex items-center gap-1">
                                    <span>⚠️</span> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password_confirmation" class="block text-[10px] font-extrabold uppercase tracking-wider" style="color:#94a3b8;">
                                    Konfirmasi Sandi
                                </label>
                                <template x-if="isMatching">
                                    <span class="text-[10px] font-extrabold text-emerald-400 flex items-center gap-1">
                                        <span>✓ Cocok</span>
                                    </span>
                                </template>
                                <template x-if="isMismatch">
                                    <span class="text-[10px] font-extrabold text-rose-400 flex items-center gap-1">
                                        <span>✕ Tidak cocok</span>
                                    </span>
                                </template>
                            </div>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                x-model="pwdConfirm"
                                placeholder="••••••••"
                                class="auth-input w-full px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all"
                                :class="isMismatch ? 'border-rose-500' : (isMatching ? 'border-emerald-500' : '')"
                                :style="isMismatch ? 'background-color:#0f1625;border:1.5px solid #f43f5e;color:#ffffff;' : (isMatching ? 'background-color:#0f1625;border:1.5px solid #10b981;color:#ffffff;' : 'background-color:#0f1625;border:1.5px solid #1e2638;color:#ffffff;')">
                        </div>
                    </div>

                    <!-- Warning banner if passwords do not match -->
                    <div x-show="isMismatch" x-cloak class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs font-bold flex items-center gap-2">
                        <span>⚠️</span>
                        <span>Konfirmasi kata sandi belum sama dengan kata sandi di sebelah kiri. Pastikan keduanya sama persis sebelum menekan tombol daftar.</span>
                    </div>

                    <button type="submit"
                        :disabled="isMismatch"
                        :class="isMismatch ? 'opacity-50 cursor-not-allowed filter grayscale' : ''"
                        class="w-full py-4 px-6 rounded-2xl brand-gradient-btn text-sm font-black transition-all duration-200 flex items-center justify-center gap-2 mt-3"
                        style="box-shadow: 0 8px 32px rgba(236,72,153,0.3);">
                        <span>Daftarkan Akun Sekarang</span>
                        <span>→</span>
                    </button>
                </form>
            </div>

            <div class="mt-6 pt-4 text-center text-xs font-medium" style="border-top:1px solid #1a2235;color:#64748b;">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-extrabold" style="color:#ec4899;" onmouseover="this.style.color='#f9a8d4';" onmouseout="this.style.color='#ec4899';">Masuk ke SIRA</a>
            </div>
        </div>

    </div>
</x-guest-layout>
