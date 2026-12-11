<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&display=swap" rel="stylesheet">

    @php
        $user = Auth::user();
        $target = $user->tujuan ?? 'Belum Ditentukan';
        
        // Dinamisasi warna gradasi berdasarkan target user
        $targetColor = match(strtolower($target)) {
            'bulking' => '#22c55e', // Hijau Neon
            'diet' => '#ef4444',    // Merah Agresif
            default => '#3b82f6'    // Biru Elektrik
        };
    @endphp

    <div class="halaman-analisis">
        <div class="wadah-konten">
            
            <div class="header-halaman">
                <div class="flex items-center gap-4 mb-2">
                    <div class="h-1 w-12 bg-green-neon rounded-full"></div>
                    <span class="text-green-neon font-black tracking-widest text-xs uppercase">Neural Analysis System</span>
                </div>
                <h2 class="judul-halaman">PROGRESS <span class="text-green-neon">INSIGHT</span></h2>
                <p class="subjudul-halaman italic">Data analitik untuk memantau evolusi fisikmu secara real-time.</p>
            </div>

            <div class="grid-utama">
                <div class="box-dark box-kondisi">
                    <div class="flex justify-between items-center mb-8">
                        <span class="text-[10px] text-gray-500 font-black tracking-widest uppercase">Current Performance</span>
                        <span class="badge-count">{{ $totalData }} DATA COLLECTED</span>
                    </div>

                    @if($totalData < 2)
                        <div class="text-center py-10">
                            <div class="relative inline-block mb-6">
                                <i class="fa-solid fa-microchip text-5xl text-slate-700"></i>
                                <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full animate-ping"></div>
                            </div>
                            <h3 class="text-2xl font-black text-white uppercase leading-tight">Data Belum <br><span class="text-slate-600">Sinkron</span></h3>
                            <p class="text-gray-500 mt-4 text-sm px-10 leading-relaxed">Sistem membutuhkan setidaknya 2 log berat badan untuk mengalkulasi tren perubahan tubuhmu.</p>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-6">
                            <h3 class="text-5xl font-black text-white mb-2">{{ $status }}</h3>
                            <div class="flex items-center gap-2 text-green-neon font-bold italic uppercase text-sm">
                                <i class="fa-solid fa-caret-{{ $selisih < 0 ? 'down' : 'up' }}"></i>
                                {{ abs($selisih) }} KG FROM START
                            </div>
                            <p class="text-gray-500 mt-6 text-center text-xs uppercase tracking-widest">Keep pushing your limits!</p>
                        </div>
                    @endif
                </div>

                <div class="box-tips" style="background: linear-gradient(135deg, {{ $targetColor }} 0%, #000 150%);">
                    <div class="overlay-dots"></div>
                    <div class="relative z-10 h-full flex flex-col justify-between">
                        <div>
                            <i class="fa-solid fa-bolt-lightning text-3xl opacity-50 mb-6"></i>
                            <h3 class="text-xs font-black tracking-[0.2em] uppercase mb-4 opacity-70">Expert Recommendation</h3>
                            <p class="text-xl md:text-2xl font-black text-white italic leading-tight">
                                "Konsistensi adalah kunci. Jangan biarkan satu hari yang buruk merusak progres satu bulanmu!"
                            </p>
                        </div>

                        <div class="pt-8 mt-8 border-t border-white/10">
                            <span class="text-[10px] font-black uppercase opacity-60 block mb-1">Primary Objective</span>
                            <h4 class="text-3xl font-black text-white uppercase tracking-tighter">{{ $target }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                <div class="box-dark p-8 flex items-center justify-between group overflow-hidden relative">
                    <div class="relative z-10">
                        <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mb-2">Last Logged Weight</p>
                        <h4 class="text-6xl font-black text-white group-hover:text-green-neon transition-colors duration-500">
                            {{ $user->berat }} <span class="text-xl text-gray-600 font-bold">KG</span>
                        </h4>
                    </div>
                    <i class="fa-solid fa-weight-scale text-8xl absolute -right-4 -bottom-4 text-slate-800/50 group-hover:text-green-neon/10 transition-all duration-500 rotate-12"></i>
                </div>

                <div class="box-dark p-8 flex items-center justify-between group overflow-hidden relative">
                    <div class="relative z-10">
                        <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mb-2">Current Height</p>
                        <h4 class="text-6xl font-black text-white group-hover:text-green-neon transition-colors duration-500">
                            {{ $user->tinggi }} <span class="text-xl text-gray-600 font-bold">CM</span>
                        </h4>
                    </div>
                    <i class="fa-solid fa-ruler-vertical text-8xl absolute -right-4 -bottom-4 text-slate-800/50 group-hover:text-green-neon/10 transition-all duration-500 -rotate-12"></i>
                </div>
            </div>

        </div>
    </div>

    <style>
        .halaman-analisis {
            padding: 4rem 0;
            background-color: #0b0f1a; /* Sangat gelap */
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
        }

        .wadah-konten {
            max-width: 80rem;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Neon Effect */
        .text-green-neon { color: #22c55e; text-shadow: 0 0 10px rgba(34, 197, 94, 0.3); }
        .bg-green-neon { background-color: #22c55e; box-shadow: 0 0 15px rgba(34, 197, 94, 0.5); }

        .judul-halaman {
            font-size: 2.8rem;
            font-weight: 900;
            letter-spacing: -0.05em;
            color: #ffffff;
            text-transform: uppercase;
            line-height: 1;
        }

        .subjudul-halaman {
            font-size: 0.95rem;
            color: #475569;
            margin-bottom: 3.5rem;
        }

        .grid-utama {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 1024px) {
            .grid-utama { grid-template-columns: 1.6fr 1fr; }
        }

        .box-dark {
            background-color: #111827;
            border-radius: 24px;
            border: 1px solid #1f2937;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .box-kondisi { padding: 3rem; }

        .badge-count {
            font-size: 10px;
            font-weight: 900;
            background-color: #000;
            color: #22c55e;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            border: 1px solid #1f2937;
        }

        .box-tips {
            padding: 3rem;
            border-radius: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }

        .overlay-dots {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: radial-gradient(rgba(255,255,255,0.15) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.4;
        }

        /* Nav & Layout Adjustments */
        nav { background-color: #0b0f1a !important; border-bottom: 1px solid #1f2937 !important; }
        
        /* Animasi halu */
        @keyframes pulse-custom {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</x-app-layout>