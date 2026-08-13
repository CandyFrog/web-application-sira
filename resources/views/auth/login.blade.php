<x-guest-layout title="Masuk - SIRA RT/RW">
    <div class="w-full max-w-md bg-white rounded-3xl p-8 border border-pink-100 shadow-xl shadow-pink-500/5 relative overflow-hidden">
        
        <!-- Header Ribbon Glow -->
        <div class="absolute -top-12 -right-12 w-32 h-32 bg-amber-200/50 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -bottom-12 -left-12 w-32 h-32 bg-pink-200/50 rounded-full blur-2xl pointer-events-none"></div>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Selamat Datang di SIRA</h2>
            <p class="text-xs text-slate-500 mt-1 font-medium">Masuk untuk mengakses layanan warga & informasi RT 05</p>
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

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="nik_or_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">NIK atau Email</label>
                <input type="text" id="nik_or_email" name="nik_or_email" value="{{ old('nik_or_email') }}" required autofocus
                    placeholder="Masukkan 16 digit NIK atau email"
                    class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all duration-200">
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">Kata Sandi</label>
                </div>
                <input type="password" id="password" name="password" required
                    placeholder="••••••••"
                    class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400 focus:bg-white transition-all duration-200">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 font-medium text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-pink-500 focus:ring-pink-400 border-slate-300">
                    Ingat Saya
                </label>
            </div>

            <button type="submit"
                class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-pink-500 to-rose-400 hover:from-pink-600 hover:to-rose-500 text-white font-bold text-sm shadow-lg shadow-pink-500/25 hover:shadow-xl hover:shadow-pink-500/30 hover:-translate-y-0.5 transition-all duration-200 active:translate-y-0">
                Masuk ke Aplikasi
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-center text-xs font-medium text-slate-500">
            Belum punya akun warga? 
            <a href="{{ route('register') }}" class="font-bold text-pink-600 hover:text-pink-700 underline decoration-pink-300">Daftar Akun Baru</a>
        </div>

        <!-- Quick Demo Credentials helper box for test presentation -->
        <div x-data="{ openDemo: false }" class="mt-6">
            <button @click="openDemo = !openDemo" type="button" class="w-full py-2 px-3 bg-amber-50 border border-amber-200 rounded-xl text-[11px] font-bold text-amber-800 flex items-center justify-center gap-2 hover:bg-amber-100 transition">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Petunjuk Demo Login (Klik di sini)</span>
            </button>
            <div x-show="openDemo" x-cloak class="mt-3 p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs space-y-2 text-slate-600">
                <div>
                    <span class="font-bold text-slate-800">Admin Pengurus RT:</span><br>
                    Email: <code class="text-pink-600 font-bold">admin@rt05.id</code> / Password: <code class="text-pink-600 font-bold">password</code>
                </div>
                <div>
                    <span class="font-bold text-slate-800">Warga Terverifikasi:</span><br>
                    Email: <code class="text-amber-700 font-bold">budi@gmail.com</code> / Password: <code class="text-amber-700 font-bold">password</code>
                </div>
            </div>
        </div>

    </div>
</x-guest-layout>
