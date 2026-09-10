<x-app-layout title="Akun Menunggu Verifikasi - SIRA">
    <div class="max-w-2xl mx-auto my-12 text-center">
        <div class="sira-card rounded-4xl p-8 sm:p-12 border sira-border shadow-2xl relative overflow-hidden">
            
            <div class="w-20 h-20 mx-auto rounded-3xl bg-amber-400/15 border border-amber-400/30 flex items-center justify-center text-amber-300 shadow-inner mb-6 animate-bounce">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <span class="px-4 py-1.5 rounded-full bg-amber-400/15 text-amber-300 font-black text-xs inline-block mb-4 border border-amber-400/30">
                STATUS: MENUNGGU VERIFIKASI PENGURUS RT
            </span>

            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight mb-3">
                Halo, <span class="text-brand-pink">{{ auth()->user()->name }}</span>!
            </h1>

            <p class="text-sm text-slate-300 leading-relaxed max-w-lg mx-auto mb-8 font-medium">
                Pendaftaran akun Anda dengan NIK <code class="px-2.5 py-1 bg-white/10 rounded-xl text-brand-pink font-mono font-bold">{{ auth()->user()->nik }}</code> telah kami terima. Pengurus RT sedang melakukan pencocokan data kependudukan.
            </p>

            <div class="bg-white/5 rounded-2xl p-6 border border-white/5 text-left mb-8 space-y-3 text-xs">
                <div class="font-extrabold text-slate-400 uppercase tracking-widest text-[11px]">Informasi Akun Pendaftaran:</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-slate-300">
                    <div><span class="font-bold text-slate-400">Email:</span> <span class="text-white font-semibold">{{ auth()->user()->email }}</span></div>
                    <div><span class="font-bold text-slate-400">No. Telp / WA:</span> <span class="text-white font-semibold">{{ auth()->user()->phone }}</span></div>
                    <div class="col-span-full"><span class="font-bold text-slate-400">Alamat:</span> <span class="text-white font-semibold">{{ auth()->user()->address }}</span></div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('login') }}" onclick="event.preventDefault(); document.getElementById('logout-form-unverified').submit();"
                    class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition">
                    Keluar / Logout
                </a>
                <form id="logout-form-unverified" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
