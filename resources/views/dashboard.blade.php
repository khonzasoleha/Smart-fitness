<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="dashboard-main-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            
            <div class="welcome-card mb-10">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div>
                        <h2 class="text-3xl font-black text-white uppercase tracking-tighter">
                            DASHBOARD <span class="text-green-neon">SMART FITNESS</span>
                        </h2>
                        <p class="text-gray-400 font-medium">Selamat datang kembali, <span class="text-white">{{ Auth::user()->name }}</span>! </p>
                    </div>
                    @if (session('success'))
                        <div class="notif-toast">
                            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="space-y-8">
                    <div class="gym-card gradient-border">
                        <p class="label-gym">Body Mass Index</p>
                        <div class="flex items-center gap-5 mt-4">
                            <h4 class="text-6xl font-black text-white tracking-tighter">{{ $bmi }}</h4>
                            <div>
                                <p class="status-badge">
                                    @if($bmi < 18.5) KURUS @elseif($bmi < 25) NORMAL @elseif($bmi < 30) OVERWEIGHT @else OBESITAS @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-1 uppercase font-bold">
                                    {{ Auth::user()->tinggi }}CM | {{ Auth::user()->berat }}KG
                                </p>
                            </div>
                        </div>
                    </div>

                    @if(isset($rekomendasi))
                    <div class="gym-card bg-slate-800/40">
                        <h3 class="text-sm font-black text-white uppercase mb-5 flex items-center gap-2">
                            <i class="fa-solid fa-bolt-lightning text-green-neon"></i> Rekomendasi Program
                        </h3>
                        <div class="space-y-3">
                            @foreach($rekomendasi as $item)
                                <div class="flex items-center gap-3 p-3 bg-slate-900/60 rounded-xl border border-slate-700">
                                    <div class="w-2 h-2 rounded-full bg-green-neon shadow-[0_0_8px_#22c55e]"></div>
                                    <p class="text-sm text-gray-300 font-semibold">{{ $item }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <div class="lg:col-span-2 space-y-8">
                    <div class="gym-card">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-sm font-black text-white uppercase">Weight Tracker</h3>
                            <span class="text-[10px] bg-green-neon/10 text-green-neon px-3 py-1 rounded-full font-black">HISTORY</span>
                        </div>
                        <div class="h-64">
                            <canvas id="weightChart"></canvas>
                        </div>
                    </div>

                    <div class="gym-card border-t-4 border-green-neon">
                        <h3 class="text-sm font-black text-white uppercase mb-6">Perbarui Data Tubuh</h3>
                        <form action="{{ route('dashboard.update') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="input-container">
                                    <label>Tinggi (cm)</label>
                                    <input type="number" name="tinggi" value="{{ Auth::user()->tinggi }}">
                                </div>
                                <div class="input-container">
                                    <label>Berat (kg)</label>
                                    <input type="number" name="berat" value="{{ Auth::user()->berat }}">
                                </div>
                                <div class="input-container">
                                    <label>Tujuan</label>
                                    <select name="tujuan">
                                        <option value="diet" {{ Auth::user()->tujuan == 'diet' ? 'selected' : '' }}>Diet</option>
                                        <option value="bulking" {{ Auth::user()->tujuan == 'bulking' ? 'selected' : '' }}>Bulking</option>
                                        <option value="maintain" {{ Auth::user()->tujuan == 'maintain' ? 'selected' : '' }}>Maintain</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-8">
                                <button type="submit" class="btn-gym-primary">
                                    UPDATE ANALISIS <i class="fa-solid fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* KUNCI PERBAIKAN: Memaksa warna background hingga ke paling bawah */
        .dashboard-main-bg {
            background-color: #0f172a !important; /* Warna gelap Slate-900 */
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
        }

        /* Memastikan elemen pembungkus dari Laravel Breeze tidak berwarna putih */
        header, main {
            background-color: #0f172a !important;
        }

        .text-green-neon { color: #22c55e; }
        .welcome-card {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 2rem;
            border-radius: 1.5rem;
            border: 1px solid #334155;
        }

        .gym-card {
            background-color: #1e293b;
            padding: 1.75rem;
            border-radius: 1.5rem;
            border: 1px solid #334155;
        }

        .gradient-border { border-left: 6px solid #22c55e; }
        
        .label-gym {
            font-size: 0.65rem;
            font-weight: 900;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .status-badge {
            background: #22c55e;
            color: white;
            padding: 0.2rem 0.8rem;
            border-radius: 6px;
            font-weight: 900;
            font-size: 0.75rem;
        }

        .input-container label {
            display: block;
            font-size: 0.65rem;
            font-weight: 800;
            color: #94a3b8;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        .input-container input, .input-container select {
            width: 100%;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 0.75rem;
            padding: 0.85rem 1.25rem;
            color: white;
        }

        .btn-gym-primary {
            width: 100%;
            background: #22c55e;
            color: white;
            padding: 1.1rem;
            border-radius: 1rem;
            font-weight: 900;
            transition: 0.3s;
        }

        .btn-gym-primary:hover {
            background: #16a34a;
            box-shadow: 0 10px 20px -5px rgba(34, 197, 94, 0.4);
        }
    </style>

    <script>
        const ctx = document.getElementById('weightChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels ?? ['Jan', 'Feb', 'Mar']) !!},
                datasets: [{
                    data: {!! json_encode($dataBerat ?? [0, 0, 0]) !!},
                    borderColor: '#22c55e',
                    borderWidth: 4,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: 'rgba(34, 197, 94, 0.05)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748b' } },
                    y: { grid: { color: '#334155' }, ticks: { color: '#64748b' } }
                }
            }
        });
    </script>
</x-app-layout>