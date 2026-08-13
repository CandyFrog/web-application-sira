<x-app-layout title="Akun Menunggu Verifikasi - SIRA">
    <div class="max-w-2xl mx-auto my-12 text-center">
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-amber-200/80 shadow-xl shadow-amber-500/5 relative overflow-hidden">
            
            <div class="w-20 h-20 mx-auto rounded-3xl bg-gradient-to-tr from-amber-300 to-yellow-200 flex items-center justify-center text-amber-800 shadow-inner mb-6 animate-bounce">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <span class="px-4 py-1.5 rounded-full bg-amber-100 text-amber-800 font-bold text-xs inline-block mb-4 border border-amber-200">
                STATUS: MENUNGGU VERIFIKASI PENGURUS RT
            </span>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight mb-3">
                Halo, {{ auth()->user()->name }}!
            </h1>

            <p class="text-sm text-slate-600 leading-relaxed max-w-lg mx-auto mb-8 font-medium">
                Pendaftaran akun Anda dengan NIK <code class="px-2 py-0.5 bg-slate-100 rounded text-pink-600 font-bold">{{ auth()->user()->nik }}</code> telah kami terima. Pengurus RT sedang melakukan pencocokan data kependudukan.
            </p>

            <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 text-left mb-8 space-y-3 text-xs">
                <div class="font-bold text-slate-700 uppercase tracking-wider text-[11px]">Informasi Akun Pendaftaran:</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-slate-600">
                    <div><span class="font-semibold text-slate-800">Email:</span> {{ auth()->user()->email }}</div>
                    <div><span class="font-semibold text-slate-800">No. Telp / WA:</span> {{ auth()->user()->phone }}</div>
                    <div class="col-span-full"><span class="font-semibold text-slate-800">Alamat:</span> {{ auth()->user()->address }}</div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('login') }}" onclick="event.preventDefault(); document.getElementById('logout-form-unverified').submit();"
                    class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Keluar / Logout
                </a>
                <form id="logout-form-unverified" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
