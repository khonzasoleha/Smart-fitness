<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&display=swap" rel="stylesheet">

    @php
        $user = Auth::user();
        $bmi = 0;
        $kategori = "Data Tidak Lengkap";
        $warna_aksen = "#94a3b8"; // Slate
        $penjelasan = "Silakan lengkapi data tinggi dan berat badan Anda di Dashboard.";

        if ($user->tinggi > 0 && $user->berat > 0) {
            $tinggiMeter = $user->tinggi / 100;
            $bmi = round($user->berat / ($tinggiMeter * $tinggiMeter), 1);

            if ($bmi < 18.5) {
                $kategori = "Kurus (Underweight)";
                $warna_aksen = "#fbbf24"; // Amber
                $penjelasan = "Berat badan Anda di bawah rata-rata. Fokuslah pada asupan kalori dan latihan beban untuk membangun otot.";
            } elseif ($bmi < 25) {
                $kategori = "Normal (Healthy Weight)";
                $warna_aksen = "#22c55e"; // Green Neon
                $penjelasan = "Kondisi tubuh Anda sangat ideal! Pertahankan pola makan sehat dan rutinitas latihan Anda.";
            } elseif ($bmi < 30) {
                $kategori = "Overweight";
                $warna_aksen = "#f97316"; // Orange
                $penjelasan = "Anda berada di atas berat badan ideal. Disarankan untuk mengatur defisit kalori dan menambah aktivitas fisik.";
            } else {
                $kategori = "Obesitas";
                $warna_aksen = "#ef4444"; // Red
                $penjelasan = "Sangat disarankan untuk mulai program diet teratur dan konsultasi dengan ahli fitness/nutrisi.";
            }
        }
    @endphp

    <div class="bmi-page-wrapper">
        <div class="max-w-xl mx-auto px-4 py-16">
            
            <div class="result-container">
                <div class="mb-10">
                    <p class="label-report">Fitness Analysis Report</p>
                    <h2 class="text-2xl font-black text-white uppercase tracking-tighter">
                        SKOR <span style="color: {{ $warna_aksen }}">BMI ANDA</span>
                    </h2>
                </div>

                <div class="score-display">
                    <div class="score-ring" style="border-color: {{ $warna_aksen }}; box-shadow: 0 0 20px {{ $warna_aksen }}33;">
                        <h1 class="text-7xl font-black text-white italic tracking-tighter">{{ $bmi }}</h1>
                    </div>
                    
                    <div class="mt-6">
                        <span class="status-badge" style="background-color: {{ $warna_aksen }};">
                            {{ $kategori }}
                        </span>
                    </div>
                </div>

                <div class="advice-card">
                    <div class="flex items-start gap-4">
                        <i class="fa-solid fa-quote-left text-2xl" style="color: {{ $warna_aksen }}"></i>
                        <p class="text-gray-300 italic font-medium leading-relaxed">
                            "{{ $penjelasan }}"
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-10">
                    <div class="info-box">
                        <span class="info-label">TINGGI BADAN</span>
                        <span class="info-value text-white">{{ $user->tinggi }} <small class="text-gray-500">CM</small></span>
                    </div>
                    <div class="info-box">
                        <span class="info-label">BERAT BADAN</span>
                        <span class="info-value text-white">{{ $user->berat }} <small class="text-gray-500">KG</small></span>
                    </div>
                </div>

                <div class="pt-8 border-t border-slate-700">
                    <a href="{{ route('dashboard') }}" class="btn-return">
                        <i class="fa-solid fa-arrow-left"></i> KEMBALI KE DASHBOARD
                    </a>
                </div>
            </div>

        </div>
    </div>

    <style>
        .bmi-page-wrapper {
            background-color: #0f172a; /* Slate 900 */
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            align-items: center;
        }

        .result-container {
            background-color: #1e293b; /* Slate 800 */
            padding: 3.5rem 2.5rem;
            border-radius: 2rem;
            border: 1px solid #334155;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        /* Aksen garis neon di atas kartu */
        .result-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, transparent, #22c55e, transparent);
        }

        .label-report {
            font-size: 0.7rem;
            font-weight: 900;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            margin-bottom: 0.5rem;
        }

        .score-display {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .score-ring {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 10px solid;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #0f172a;
        }

        .status-badge {
            color: white;
            padding: 0.4rem 1.25rem;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .advice-card {
            background-color: rgba(15, 23, 42, 0.5);
            padding: 1.5rem;
            border-radius: 1.25rem;
            border-left: 4px solid #334155;
            margin-bottom: 2.5rem;
            text-align: left;
        }

        .info-box {
            background-color: #0f172a;
            padding: 1.25rem;
            border-radius: 1rem;
            border: 1px solid #334155;
        }

        .info-label {
            display: block;
            font-size: 0.6rem;
            font-weight: 800;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1.5rem;
            font-weight: 900;
        }

        .btn-return {
            color: #94a3b8;
            font-weight: 800;
            text-decoration: none;
            font-size: 0.8rem;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            letter-spacing: 0.05em;
        }

        .btn-return:hover {
            color: #22c55e;
            transform: translateX(-5px);
        }

        /* Menghilangkan header default laravel breeze jika ada */
        nav { background-color: #0f172a !important; border-bottom: 1px solid #334155 !important; }
    </style>
</div>
</x-app-layout>