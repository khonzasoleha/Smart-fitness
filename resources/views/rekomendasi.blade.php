<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&display=swap" rel="stylesheet">

    @php
        $user = Auth::user();
        $tinggiMeter = $user->tinggi / 100;
        $bmi = ($tinggiMeter > 0) ? round($user->berat / ($tinggiMeter * $tinggiMeter), 1) : 0;
        
        // Logika Program
        if ($bmi > 0 && $bmi < 18.5) {
            $program = "Bulking & Strength";
            $icon = "fa-dumbbell";
            $color = "#22c55e"; // Green Neon
            $deskripsi = "Fokus pada pembentukan massa otot dan peningkatan tenaga maksimal.";
            $latihan = [
                ['nama' => 'Push Up & Pull Up', 'tipe' => 'Strength', 'durasi' => '3 Set x 12 Rep', 'img' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=200'],
                ['nama' => 'Squat dengan Beban', 'tipe' => 'Legs', 'durasi' => '4 Set x 10 Rep', 'img' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=200'],
                ['nama' => 'Angkat Barbell', 'tipe' => 'Power', 'durasi' => '3 Set x 8 Rep', 'img' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?q=80&w=200']
            ];
        } elseif ($bmi >= 18.5 && $bmi < 25) {
            $program = "Maintenance & Fitness";
            $icon = "fa-heart-pulse";
            $color = "#3b82f6"; // Blue
            $deskripsi = "Fokus menjaga kebugaran tubuh agar tetap ideal, atletis, dan bugar.";
            $latihan = [
                ['nama' => 'Jogging Santai', 'tipe' => 'Cardio', 'durasi' => '20 Menit', 'img' => 'https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?q=80&w=200'],
                ['nama' => 'Plank & Core Workout', 'tipe' => 'Abs', 'durasi' => '3 Menit', 'img' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=200'],
                ['nama' => 'Full Body Stretching', 'tipe' => 'Flexibility', 'durasi' => '10 Menit', 'img' => 'https://images.unsplash.com/photo-1552674605-db6ffd4facb5?q=80&w=200']
            ];
        } elseif ($bmi >= 25) {
            $program = "Weight Loss & Cardio";
            $icon = "fa-fire-flame-curved";
            $color = "#ef4444"; // Red
            $deskripsi = "Fokus pada pembakaran kalori maksimal dan peningkatan kesehatan jantung.";
            $latihan = [
                ['nama' => 'Lari / Skipping', 'tipe' => 'Cardio', 'durasi' => '30-45 Menit', 'img' => 'https://images.unsplash.com/photo-1434596922112-19c563067271?q=80&w=200'],
                ['nama' => 'Burpees', 'tipe' => 'HIIT', 'durasi' => '3 Set x 15 Rep', 'img' => 'https://images.unsplash.com/photo-1599058917232-d750c185967c?q=80&w=200'],
                ['nama' => 'Cycling (Bersepeda)', 'tipe' => 'Cardio', 'durasi' => '30 Menit', 'img' => 'https://images.unsplash.com/photo-1517649763962-0c623066013b?q=80&w=200']
            ];
        } else {
            $program = "Data Belum Lengkap";
            $icon = "fa-circle-exclamation";
            $color = "#64748b";
            $latihan = [];
        }
    @endphp

    <div class="workout-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            
            <div class="program-banner mb-12">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="icon-circle" style="background: {{ $color }}22; color: {{ $color }}; border: 2px solid {{ $color }};">
                        <i class="fa-solid {{ $icon }} text-5xl"></i>
                    </div>
                    <div class="text-center md:text-left">
                        <p class="text-green-neon font-black tracking-widest text-xs uppercase mb-2">Your Personalized Plan</p>
                        <h2 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter mb-3">
                            PROGRAM: <span style="color: {{ $color }}">{{ $program }}</span>
                        </h2>
                        <p class="text-gray-400 font-medium max-w-2xl">{{ $deskripsi ?? 'Silakan lengkapi profil fisik Anda di dashboard untuk mendapatkan program.' }}</p>
                    </div>
                </div>
            </div>

            @if(count($latihan) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($latihan as $l)
                        <div class="workout-card group">
                            <div class="card-image">
                                <img src="{{ $l['img'] }}" alt="{{ $l['nama'] }}">
                                <div class="image-overlay"></div>
                                <span class="type-tag" style="background: {{ $color }}">{{ $l['tipe'] }}</span>
                            </div>
                            <div class="card-body">
                                <h4 class="text-xl font-black text-white uppercase mb-2 group-hover:text-green-neon transition-colors">
                                    {{ $l['nama'] }}
                                </h4>
                                <div class="flex items-center gap-2 text-gray-400 font-bold text-sm">
                                    <i class="fa-regular fa-clock"></i>
                                    <span>ESTIMASI: {{ $l['durasi'] }}</span>
                                </div>
                                <button class="start-btn mt-6">
                                    MULAI LATIHAN <i class="fa-solid fa-play ml-2 text-xs"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-triangle-exclamation text-6xl text-gray-700 mb-6"></i>
                    <h3 class="text-2xl font-black text-white uppercase">Data Tidak Ditemukan</h3>
                    <p class="text-gray-500 mt-2 mb-8">Kami membutuhkan data tinggi dan berat badanmu untuk merancang latihan.</p>
                    <a href="{{ route('dashboard') }}" class="btn-return">KE DASHBOARD</a>
                </div>
            @endif

        </div>
    </div>

    <style>
        .workout-page {
            background-color: #0f172a; /* Slate 900 */
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
        }

        .text-green-neon { color: #22c55e; }

        .program-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 3rem;
            border-radius: 2rem;
            border: 1px solid #334155;
            position: relative;
            overflow: hidden;
        }

        .icon-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 30px rgba(0,0,0,0.3);
        }

        .workout-card {
            background: #1e293b;
            border-radius: 1.5rem;
            overflow: hidden;
            border: 1px solid #334155;
            transition: all 0.3s ease;
        }

        .workout-card:hover {
            transform: translateY(-10px);
            border-color: #22c55e;
            box-shadow: 0 20px 40px -15px rgba(0,0,0,0.7);
        }

        .card-image {
            height: 200px;
            position: relative;
            overflow: hidden;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(40%) brightness(0.7);
            transition: 0.5s;
        }

        .workout-card:hover .card-image img {
            filter: grayscale(0%) brightness(1);
            transform: scale(1.1);
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 50%;
            background: linear-gradient(to top, #1e293b, transparent);
        }

        .type-tag {
            position: absolute;
            top: 1rem;
            right: 1rem;
            color: white;
            font-size: 0.65rem;
            font-weight: 900;
            padding: 0.4rem 0.8rem;
            border-radius: 0.5rem;
            text-transform: uppercase;
        }

        .card-body {
            padding: 1.5rem;
        }

        .start-btn {
            width: 100%;
            background: #0f172a;
            color: white;
            padding: 0.8rem;
            border-radius: 0.75rem;
            font-weight: 800;
            font-size: 0.75rem;
            border: 1px solid #334155;
            transition: 0.3s;
        }

        .workout-card:hover .start-btn {
            background: #22c55e;
            color: white;
            border-color: #22c55e;
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            border: 2px dashed #334155;
            border-radius: 2rem;
        }

        .btn-return {
            background: #22c55e;
            color: white;
            padding: 1rem 2rem;
            border-radius: 1rem;
            font-weight: 900;
            text-decoration: none;
            display: inline-block;
        }

        /* Nav Override */
        nav { background-color: #0f172a !important; border-bottom: 1px solid #334155 !important; }
    </style>
</x-app-layout>