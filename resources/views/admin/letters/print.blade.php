<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SURAT PENGANTAR - {{ $letter->letter_number }}</title>
    <!-- Google Fonts: Times/Georgia clean print look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Merriweather', serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            .no-print {
                display: none !important;
            }
            .print-paper {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
        .header-font {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
    <script>
        // Auto-open print dialog saat halaman dimuat
        window.addEventListener('load', function() {
            // Kecil delay biar konten (font, dsb) keburu load
            setTimeout(function() {
                window.print();
            }, 600);
        });
    </script>
</head>
<body class="py-8 px-4 sm:px-6">

    <!-- Action Toolbar (Hidden during print) -->
    <div class="max-w-4xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('admin.letters') }}" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs header-font transition">
            &larr; Kembali ke Admin
        </a>
        <button onclick="window.print()" class="px-6 py-2.5 rounded-xl bg-pink-600 hover:bg-pink-700 text-white font-bold text-xs header-font shadow-lg shadow-pink-500/30 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak PDF / Print Surat</span>
        </button>
    </div>

    <!-- Official Paper Sheet Container -->
    <div class="max-w-4xl mx-auto bg-white p-10 sm:p-14 rounded-2xl shadow-xl border border-slate-200 print-paper">
        
        <!-- Kop Surat Header -->
        <div class="text-center border-b-4 border-double border-slate-900 pb-4 mb-6 header-font">
            <div class="uppercase text-xs font-bold tracking-widest text-slate-600">RUKUN TETANGGA 05 RUKUN WARGA 02</div>
            <div class="uppercase text-lg sm:text-xl font-extrabold tracking-wider text-slate-900 mt-0.5">KELURAHAN MANDIRI KECAMATAN KEBAYORAN</div>
            <div class="text-[11px] text-slate-500 mt-1">
                Sekretariat: Jl. Mawar Indah No. 01, RT 05 / RW 02 &bull; No. Telp: 0812-9988-7766
            </div>
        </div>

        <!-- Title of Letter -->
        <div class="text-center mb-8">
            <h1 class="text-lg sm:text-xl font-bold uppercase underline tracking-wider">SURAT PENGANTAR</h1>
            <div class="text-xs font-mono text-slate-700 mt-1">
                Nomor: {{ $letter->letter_number }}
            </div>
        </div>

        <!-- Body Opening -->
        <p class="text-sm leading-relaxed mb-6 text-justify">
            Yang bertanda tangan di bawah ini Pengurus RT 05 / RW 02 Kelurahan Mandiri, dengan ini menerangkan bahwa:
        </p>

        <!-- Citizen Identity Details Table -->
        <div class="ml-4 sm:ml-8 mb-6 text-sm leading-relaxed space-y-2">
            <div class="grid grid-cols-12">
                <div class="col-span-4 sm:col-span-3 font-semibold">Nama Lengkap</div>
                <div class="col-span-1 text-center">:</div>
                <div class="col-span-7 sm:col-span-8 font-bold uppercase">{{ $letter->user->name }}</div>
            </div>
            <div class="grid grid-cols-12">
                <div class="col-span-4 sm:col-span-3 font-semibold">NIK</div>
                <div class="col-span-1 text-center">:</div>
                <div class="col-span-7 sm:col-span-8 font-mono font-bold">{{ $letter->user->nik }}</div>
            </div>
            <div class="grid grid-cols-12">
                <div class="col-span-4 sm:col-span-3 font-semibold">Nomor Telepon</div>
                <div class="col-span-1 text-center">:</div>
                <div class="col-span-7 sm:col-span-8">{{ $letter->user->phone }}</div>
            </div>
            <div class="grid grid-cols-12">
                <div class="col-span-4 sm:col-span-3 font-semibold">Alamat Domisili</div>
                <div class="col-span-1 text-center">:</div>
                <div class="col-span-7 sm:col-span-8">{{ $letter->user->address }}</div>
            </div>
        </div>

        <!-- Purpose / Maksud Surat -->
        <p class="text-sm leading-relaxed mb-4 text-justify">
            Orang tersebut di atas adalah benar-benar warga yang berdomisili di lingkungan RT 05 / RW 02 dan bermaksud mengajukan <strong class="underline">{{ $letter->letter_type }}</strong> dengan keperluan:
        </p>

        <div class="p-4 bg-slate-50 border border-slate-300 rounded-xl text-sm italic mb-8 font-serif leading-relaxed">
            "{{ $letter->purpose }}"
        </div>

        <!-- Body Closing -->
        <p class="text-sm leading-relaxed mb-12 text-justify">
            Demikian Surat Pengantar ini dibuat untuk dapat dipergunakan sebagaimana mestinya dan agar pihak yang berkepentingan dapat maklum.
        </p>

        <!-- Signatures & Stamp Block -->
        <div class="grid grid-cols-2 gap-8 text-center text-xs header-font">
            <div>
                <div>Mengetahui,</div>
                <div class="font-bold text-slate-800">Ketua RW 02</div>
                <div class="h-24 flex items-center justify-center text-slate-300 italic text-[11px]">
                    (Tanda Tangan & Stempel RW)
                </div>
                <div class="font-bold text-slate-900 border-b border-slate-800 inline-block px-4 pb-0.5">
                    Bapak H. Sastro Wardoyo
                </div>
            </div>

            <div>
                <div>Jakarta, {{ $letter->processed_at ? $letter->processed_at->format('d F Y') : date('d F Y') }}</div>
                <div class="font-bold text-slate-800">Ketua RT 05</div>
                
                <!-- Digital QR / Stamp Badge Visual -->
                <div class="h-24 flex items-center justify-center relative">
                    <div class="w-20 h-20 rounded-full border-2 border-pink-500/40 border-dashed flex items-center justify-center p-1 opacity-80">
                        <div class="w-full h-full rounded-full border border-pink-500/60 bg-pink-50/50 flex flex-col items-center justify-center text-[9px] text-pink-700 font-extrabold leading-tight">
                            <span>VERIFIED</span>
                            <span>RT 05 SIRA</span>
                            <span class="text-[7px]">DIGITAL STAMP</span>
                        </div>
                    </div>
                </div>

                <div class="font-bold text-slate-900 border-b border-slate-800 inline-block px-4 pb-0.5">
                    Bapak Handoko
                </div>
            </div>
        </div>

    </div>

</body>
</html>
