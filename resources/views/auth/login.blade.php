<x-guest-layout title="Masuk - SIRA RT/RW">

    <!-- Login Card - Glassmorphism Split Layout -->
    <div class="w-full max-w-4xl my-6" style="display:grid; grid-template-columns:1fr; gap:0;">
        <div class="rounded-[2.2rem] overflow-hidden shadow-2xl flex flex-col lg:flex-row"
             style="background: rgba(13,18,28,0.95); border:1px solid rgba(30,34,50,0.8); box-shadow: 0 32px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(236,72,153,0.08);">

            <!-- LEFT: Artwork Panel -->
            <div class="lg:w-[42%] relative p-8 sm:p-10 flex flex-col justify-between overflow-hidden min-h-[280px] lg:min-h-[560px]"
                 style="background: linear-gradient(145deg, #1a0a28 0%, #200e3a 45%, #110c24 100%);">

                <!-- Decorative orbs -->
                <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;background:rgba(236,72,153,0.25);border-radius:9999px;filter:blur(60px);"></div>
                <div style="position:absolute;bottom:-60px;left:-40px;width:220px;height:220px;background:rgba(250,204,21,0.15);border-radius:9999px;filter:blur(70px);"></div>
                <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:300px;height:150px;background:rgba(236,72,153,0.08);border-radius:9999px;filter:blur(50px);"></div>

                <!-- Badge -->
                <div class="relative z-10 flex items-center justify-between">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-extrabold tracking-widest uppercase"
                         style="background:rgba(0,0,0,0.35);border:1px solid rgba(255,255,255,0.12);backdrop-filter:blur(8px);">
                        <span style="color:#facc15;">SIRA</span>
                        <span style="color:rgba(255,255,255,0.4);">•</span>
                        <span style="color:#f1f5f9;">Digital RT 05</span>
                    </div>
                    <div style="width:8px;height:8px;border-radius:9999px;background:#4ade80;box-shadow:0 0 0 3px rgba(74,222,128,0.25);" class="animate-pulse"></div>
                </div>

                <!-- Main Artwork Text -->
                <div class="relative z-10 py-6 flex-1 flex flex-col justify-center">
                    <div class="text-[11px] font-extrabold uppercase tracking-widest mb-3" style="color:rgba(236,72,153,0.8);">Selamat Datang Kembali</div>
                    <h2 class="text-2xl sm:text-3xl font-black leading-tight mb-4 text-white" style="text-shadow: 0 2px 20px rgba(236,72,153,0.3);">
                        Solusi Cerdas<br>Warga Mandiri &<br>Transparan
                    </h2>
                    <p class="text-sm leading-relaxed font-medium" style="color:rgba(255,255,255,0.65);">
                        Urus surat pengantar kilat, laporkan aspirasi lingkungan, dan pantau iuran bulanan kapan saja.
                    </p>

                    <!-- Feature chips -->
                    <div class="mt-6 space-y-2">
                        @foreach(['📄 Surat Pengantar Otomatis', '📢 Lapor Pengaduan Real-time', '💰 Transparansi Kas RT'] as $feat)
                        <div class="flex items-center gap-2.5 text-xs font-bold" style="color:rgba(255,255,255,0.8);">
                            <span style="color:#facc15; font-size:15px; line-height:1;">✓</span>
                            <span>{{ $feat }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bottom info pill -->
                <div class="relative z-10 rounded-2xl p-4 flex items-center justify-between text-xs"
                     style="background:rgba(0,0,0,0.35);border:1px solid rgba(255,255,255,0.1);backdrop-filter:blur(8px);">
                    <div>
                        <div class="text-[9px] uppercase font-extrabold tracking-widest mb-0.5" style="color:rgba(236,72,153,0.7);">Wilayah RT 05 / RW 02</div>
                        <div class="font-extrabold text-white text-sm">Kelurahan Mandiri</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold"
                          style="background:rgba(74,222,128,0.15);color:#4ade80;border:1px solid rgba(74,222,128,0.3);">
                        🟢 Online 24 Jam
                    </span>
                </div>
            </div>

            <!-- RIGHT: Login Form -->
            <div class="flex-1 p-7 sm:p-10 lg:p-12 flex flex-col justify-center" style="background:transparent;">

                <!-- Header -->
                <div class="mb-7">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest" style="color:#facc15;">Autentikasi Akun</span>
                        <a href="{{ route('register') }}" class="text-[11px] font-extrabold flex items-center gap-1 transition"
                           style="color:#ec4899;" onmouseover="this.style.color='#f9a8d4';" onmouseout="this.style.color='#ec4899';">
                            Daftar Akun Baru →
                        </a>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Welcome Back</h1>
                    <p class="text-sm mt-1.5 font-medium" style="color:#64748b;">
                        Masuk ke layanan administrasi RT 05 / RW 02
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-5 p-4 rounded-2xl text-xs font-bold" style="background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.3);color:#fca5a5;">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="nik_or_email" class="block text-[10px] font-extrabold uppercase tracking-wider mb-2" style="color:#94a3b8;">
                            NIK (16 Digit) atau Email
                        </label>
                        <input type="text" id="nik_or_email" name="nik_or_email" value="{{ old('nik_or_email') }}" required autofocus
                            placeholder="Contoh: 317101... atau nama@email.com"
                            class="auth-input w-full px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all"
                            style="background-color:#0f1625;border:1.5px solid #1e2638;color:#ffffff;">
                    </div>

                    <div>
                        <label for="password" class="block text-[10px] font-extrabold uppercase tracking-wider mb-2" style="color:#94a3b8;">
                            Kata Sandi
                        </label>
                        <input type="password" id="password" name="password" required
                            placeholder="••••••••"
                            class="auth-input w-full px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all"
                            style="background-color:#0f1625;border:1.5px solid #1e2638;color:#ffffff;">
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 font-bold cursor-pointer" style="color:#64748b;">
                            <input type="checkbox" name="remember"
                                   style="width:14px;height:14px;accent-color:#ec4899;border-radius:4px;">
                            <span>Ingat sesi login saya</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full py-4 px-6 rounded-2xl brand-gradient-btn text-sm font-black shadow-lg transition-all mt-2 flex items-center justify-center gap-2"
                            style="box-shadow: 0 8px 32px rgba(236,72,153,0.3);">
                        <span>Masuk ke Dashboard</span>
                        <span>→</span>
                    </button>
                </form>

                <!-- Demo Credentials -->
                <div x-data="{ openDemo: false }" class="mt-7 pt-5" style="border-top:1px solid #1a2235;">
                    <button @click="openDemo = !openDemo" type="button"
                        class="w-full py-2.5 px-4 rounded-2xl text-xs font-bold flex items-center justify-center gap-2 transition"
                        style="background-color:#0f1625;border:1px solid #1a2235;color:#64748b;"
                        onmouseover="this.style.color='#94a3b8';this.style.borderColor='#1e2638';"
                        onmouseout="this.style.color='#64748b';this.style.borderColor='#1a2235';">
                        <span style="color:#facc15;">🔑</span>
                        <span>Petunjuk Akun Demo Pengujian (Klik Disini)</span>
                    </button>

                    <div x-show="openDemo" x-cloak class="mt-3 p-4 rounded-2xl text-xs space-y-2.5"
                         style="background-color:#0f1625;border:1px solid #1a2235;color:#94a3b8;">
                        <div>
                            <span class="font-extrabold" style="color:#f472b6;">Akun Pengurus RT (Admin):</span><br>
                            Email: <code class="font-mono font-bold px-1.5 py-0.5 rounded" style="background:rgba(0,0,0,0.4);color:#f1f5f9;">admin@rt05.id</code>
                            &bull; Sandi: <code class="font-mono font-bold px-1.5 py-0.5 rounded" style="background:rgba(0,0,0,0.4);color:#f1f5f9;">password</code>
                        </div>
                        <div>
                            <span class="font-extrabold" style="color:#facc15;">Akun Warga Terverifikasi:</span><br>
                            Email: <code class="font-mono font-bold px-1.5 py-0.5 rounded" style="background:rgba(0,0,0,0.4);color:#f1f5f9;">budi@gmail.com</code>
                            &bull; Sandi: <code class="font-mono font-bold px-1.5 py-0.5 rounded" style="background:rgba(0,0,0,0.4);color:#f1f5f9;">password</code>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</x-guest-layout>

