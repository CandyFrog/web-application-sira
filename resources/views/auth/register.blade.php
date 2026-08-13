<x-guest-layout title="Pendaftaran Warga Baru - SIRA RT/RW">
    <div class="w-full max-w-lg bg-white rounded-3xl p-8 border border-pink-100 shadow-xl shadow-pink-500/5 relative overflow-hidden my-6">
        
        <div class="text-center mb-8">
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Registrasi Warga Baru</h2>
            <p class="text-xs text-slate-500 mt-1 font-medium">Lengkapi data diri Anda untuk mendaftar layanan digital RT 05</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- NIK Input -->
            <div>
                <label for="nik" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex justify-between">
                    <span>Nomor Induk Kependudukan (NIK)</span>
                    <span class="text-[11px] text-pink-600 font-normal">Harus 16 Digit Angka</span>
                </label>
                <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required maxlength="16" pattern="[0-9]{16}"
                    placeholder="Contoh: 3171012345670001"
                    class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all">
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap (Sesuai KTP)</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    placeholder="Contoh: Ahmad Subagyo"
                    class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all">
            </div>

            <!-- Grid Email & No HP -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        placeholder="nama@email.com"
                        class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nomor No. HP / WA</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                        placeholder="081234567890"
                        class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Alamat Lengkap -->
            <div>
                <label for="address" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Rumah / Blok & No. Rumah</label>
                <textarea id="address" name="address" rows="2" required
                    placeholder="Contoh: Jl. Mawar Indah No. 14, RT 05 / RW 02"
                    class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all">{{ old('address') }}</textarea>
            </div>

            <!-- Grid Kata Sandi & Konfirmasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                    <input type="password" id="password" name="password" required
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all">
                </div>
            </div>

            <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200/80 text-[11px] text-amber-800 leading-relaxed font-medium">
                💡 <span class="font-bold">Catatan:</span> Setelah mendaftar, akun Anda akan diverifikasi oleh Pengurus RT sebelum dapat mengajukan surat & pengaduan.
            </div>

            <button type="submit"
                class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-pink-500 to-rose-400 hover:from-pink-600 hover:to-rose-500 text-white font-bold text-sm shadow-lg shadow-pink-500/25 hover:shadow-xl hover:shadow-pink-500/30 hover:-translate-y-0.5 transition-all duration-200 active:translate-y-0">
                Daftarkan Akun Warga
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs font-medium text-slate-500">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" class="font-bold text-pink-600 hover:text-pink-700 underline decoration-pink-300">Masuk Sekarang</a>
        </div>

    </div>
</x-guest-layout>
