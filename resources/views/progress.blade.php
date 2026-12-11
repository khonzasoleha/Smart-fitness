<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&display=swap" rel="stylesheet">

    <div class="halaman-progress">
        <div class="wadah-konten">
            
            <div class="header-halaman">
                <div class="flex items-center gap-4 mb-2">
                    <div class="h-1 w-12 bg-green-neon rounded-full"></div>
                    <span class="text-green-neon font-black tracking-widest text-xs uppercase">Your Transformation</span>
                </div>
                <h2 class="judul-halaman">PERFORMANCE <span class="text-green-neon">TRACKER</span></h2>
                <p class="subjudul-halaman italic">"Consistency is the key to all physical transformations."</p>
            </div>

            @if (session('success'))
                <div class="notifikasi-sukses">
                    <i class="fa-solid fa-fire-glow mr-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="grid-utama">
                <div class="box-dark box-input">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fa-solid fa-weight-scale text-green-neon text-xl"></i>
                        <h3 class="judul-kecil">LOG YOUR WEIGHT</h3>
                    </div>

                    <form action="{{ route('dashboard.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tinggi" value="{{ Auth::user()->tinggi }}">
                        <input type="hidden" name="tujuan" value="{{ Auth::user()->tujuan }}">
                        
                        <div class="grup-input">
                            <label class="label-berat">Current Weight (kg)</label>
                            <input type="number" name="berat" value="{{ Auth::user()->berat }}" class="input-kotak" required step="0.1">
                        </div>
                        <button type="submit" class="tombol-simpan">
                            UPDATE PROGRESS <i class="fa-solid fa-chevron-right ml-2 text-xs"></i>
                        </button>
                    </form>
                    
                    <div class="mt-8 pt-6 border-t border-slate-700">
                        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Tips:</p>
                        <p class="text-xs text-gray-400 mt-2 leading-relaxed">Timbang berat badan Anda di pagi hari saat perut kosong untuk data yang paling akurat.</p>
                    </div>
                </div>

                <div class="box-dark box-grafik">
                    <div class="header-grafik">
                        <div>
                            <h3 class="label-grafik">WEIGHT CHANGE ANALYSIS</h3>
                            <p class="text-[10px] text-gray-500">Last 7 Sessions Data</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="pulse-dot"></span>
                            <span class="badge-live italic">LIVE ANALYTICS</span>
                        </div>
                    </div>
                    <div class="area-chart">
                        <canvas id="weightChartProgress"></canvas>
                    </div>
                </div>
            </div>

            <div class="box-dark box-tabel">
                <div class="header-tabel">
                    <h3 class="judul-tabel">HISTORY LOGS</h3>
                </div>
                <div class="wadah-tabel">
                    <table class="tabel-riwayat">
                        <thead>
                            <tr class="baris-judul">
                                <th class="kolom-judul">DATE RECORDED</th>
                                <th class="kolom-judul">WEIGHT</th>
                                <th class="kolom-judul">TARGET STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="isi-tabel">
                            @foreach(Auth::user()->weightHistories()->latest()->take(5)->get() as $history)
                            <tr class="baris-data">
                                <td class="data-item font-black text-gray-300">
                                    <i class="fa-regular fa-calendar-check mr-2 text-green-neon"></i>
                                    {{ \Carbon\Carbon::parse($history->recorded_at)->format('d M Y') }}
                                </td>
                                <td class="data-item font-black text-white text-lg">
                                    {{ $history->weight }} <small class="text-gray-500">KG</small>
                                </td>
                                <td class="data-item">
                                    <span class="badge-update">VERIFIED</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .halaman-progress {
            padding: 4rem 0;
            background-color: #0f172a; /* Slate 900 */
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            color: #f8fafc;
        }

        .wadah-konten {
            max-width: 80rem;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .text-green-neon { color: #22c55e; }
        .bg-green-neon { background-color: #22c55e; }

        .judul-halaman {
            font-size: 2.5rem;
            font-weight: 900;
            letter-spacing: -0.05em;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .subjudul-halaman {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 3rem;
        }

        .notifikasi-sukses {
            margin-bottom: 2rem;
            padding: 1.25rem;
            background-color: rgba(34, 197, 94, 0.1);
            border: 1px solid #22c55e;
            color: #22c55e;
            border-radius: 1rem;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }

        .grid-utama {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 1024px) {
            .grid-utama { grid-template-columns: 350px 1fr; }
        }

        .box-dark {
            background-color: #1e293b; /* Slate 800 */
            border-radius: 2rem;
            border: 1px solid #334155;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .box-input, .box-grafik { padding: 2.5rem; }

        .judul-kecil {
            font-size: 0.9rem;
            font-weight: 900;
            letter-spacing: 0.1em;
            color: #f8fafc;
        }

        .label-berat {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 0.75rem;
            letter-spacing: 0.05em;
        }

        .input-kotak {
            width: 100%;
            border-radius: 1rem;
            border: 2px solid #334155;
            padding: 1rem;
            background-color: #0f172a;
            color: white;
            font-weight: 800;
            font-size: 1.25rem;
            transition: 0.3s;
        }

        .input-kotak:focus {
            border-color: #22c55e;
            outline: none;
            box-shadow: 0 0 15px rgba(34, 197, 94, 0.2);
        }

        .tombol-simpan {
            width: 100%;
            padding: 1.25rem;
            background-color: #22c55e;
            color: white;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border-radius: 1rem;
            border: none;
            margin-top: 1.5rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .tombol-simpan:hover {
            background-color: #16a34a;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(22, 163, 74, 0.3);
        }

        .header-grafik {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
        }

        .label-grafik {
            font-size: 0.9rem;
            font-weight: 900;
            color: #f8fafc;
            letter-spacing: 0.05em;
        }

        .badge-live {
            font-size: 10px;
            color: #22c55e;
            font-weight: 900;
            letter-spacing: 0.1em;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #22c55e;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .area-chart { height: 300px; }

        .header-tabel {
            padding: 2rem 2.5rem;
            border-bottom: 1px solid #334155;
            background-color: rgba(15, 23, 42, 0.3);
        }

        .judul-tabel {
            font-size: 0.9rem;
            font-weight: 900;
            color: #f8fafc;
            letter-spacing: 0.1em;
        }

        .tabel-riwayat { width: 100%; border-collapse: collapse; }

        .kolom-judul {
            padding: 1.25rem 2.5rem;
            font-size: 11px;
            font-weight: 900;
            color: #64748b;
            text-transform: uppercase;
            text-align: left;
            background-color: rgba(15, 23, 42, 0.2);
        }

        .baris-data {
            border-bottom: 1px solid #334155;
            transition: 0.3s;
        }

        .baris-data:hover { background-color: rgba(255, 255, 255, 0.02); }

        .data-item { padding: 1.5rem 2.5rem; font-size: 0.95rem; }

        .badge-update {
            padding: 0.4rem 0.8rem;
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            font-size: 10px;
            font-weight: 900;
            border-radius: 0.5rem;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        /* Nav Override */
        nav { background-color: #0f172a !important; border-bottom: 1px solid #334155 !important; }
    </style>

    <script>
        const ctx = document.getElementById('weightChartProgress').getContext('2d');
        
        // Gradien untuk grafik
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(34, 197, 94, 0.4)');
        gradient.addColorStop(1, 'rgba(34, 197, 94, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Weight (kg)',
                    data: {!! json_encode($dataBerat) !!},
                    borderColor: '#22c55e',
                    backgroundColor: gradient,
                    borderWidth: 4,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#22c55e',
                    pointBorderColor: '#1e293b',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { family: 'Montserrat', weight: 'bold' },
                        bodyFont: { family: 'Montserrat' },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { family: 'Montserrat', weight: 'bold' } }
                    },
                    y: {
                        grid: { color: '#334155', borderDash: [5, 5] },
                        ticks: { color: '#64748b', font: { family: 'Montserrat', weight: 'bold' } },
                        beginAtZero: false
                    }
                }
            }
        });
    </script>
</x-app-layout>