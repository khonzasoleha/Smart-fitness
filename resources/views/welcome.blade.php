<x-app-layout>
    <div class="halaman-depan">
        <header class="hero">
            <div class="overlay"></div>
            
            <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070" class="hero-img" alt="Gym Background">

            <nav class="navigasi">
                <div class="logo-app">Smart<span class="warna-hijau">Fitness.</span></div>
                <div class="menu-nav">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="link-nav">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="link-nav-jarak">Log in</a>
                            <a href="{{ route('register') }}" class="tombol-mulai">Mulai Sekarang</a>
                        @endauth
                    @endif
                </div>
            </nav>

            <div class="konten-utama">
                <h1 class="judul-besar">
                    Transformasi Tubuh Jadi <br><span class="warna-hijau text-glow">Lebih Cerdas</span>
                </h1>
                <p class="deskripsi-teks">
                    Pantau skor BMI kamu secara real-time, dapatkan rekomendasi latihan yang dipersonalisasi, dan capai target fitness kamu lebih cepat dengan teknologi terkini.
                </p>
                <div class="wadah-tombol">
                    <a href="{{ route('register') }}" class="tombol-daftar">Mulai Perjalananmu</a>
                </div>
            </div>
        </header>

        <section class="fitur-section">
            <div class="container-fitur">
                <div class="kartu-fitur">
                    <div class="icon">📊</div>
                    <h3>Cek BMI</h3>
                    <p>Pantau kesehatan tubuhmu dengan perhitungan BMI yang presisi setiap hari.</p>
                </div>
                <div class="kartu-fitur">
                    <div class="icon">🏋️</div>
                    <h3>Latihan Khusus</h3>
                    <p>Dapatkan rekomendasi gerakan latihan yang sesuai dengan kondisi fisikmu.</p>
                </div>
                <div class="kartu-fitur">
                    <div class="icon">📈</div>
                    <h3>Pantau Progress</h3>
                    <p>Lihat grafik perkembangan tubuhmu secara visual dan mudah dipahami.</p>
                </div>
            </div>
        </section>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
        }

        .halaman-depan {
            background-color: #0f172a; /* Warna dark biru/hitam */
            color: white;
            min-height: 100vh;
        }

        /* Hero Section Styling */
        .hero {
            position: relative;
            height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .hero-img {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-cover: cover;
            z-index: 1;
        }

        .overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(15, 23, 42, 0.7), #0f172a);
            z-index: 2;
        }

        .navigasi {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
        }

        .logo-app {
            font-size: 1.8rem;
            font-weight: 900;
            color: white;
            letter-spacing: -1px;
        }

        .warna-hijau {
            color: #22c55e;
        }

        .text-glow {
            text-shadow: 0 0 15px rgba(34, 197, 94, 0.5);
        }

        /* Menu Navigasi */
        .link-nav, .link-nav-jarak {
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .link-nav-jarak { margin-right: 2rem; }

        .link-nav:hover, .link-nav-jarak:hover { color: white; }

        .tombol-mulai {
            background-color: #22c55e;
            color: white;
            padding: 0.7rem 1.8rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 0 4px 14px 0 rgba(34, 197, 94, 0.39);
        }

        .tombol-mulai:hover { background-color: #16a34a; transform: translateY(-2px); }

        /* Konten Utama */
        .konten-utama {
            position: relative;
            z-index: 3;
            text-align: center;
            margin: auto;
            max-width: 900px;
            padding: 0 20px;
        }

        .judul-besar {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .deskripsi-teks {
            font-size: 1.2rem;
            color: #94a3b8;
            margin-bottom: 40px;
            line-height: 1.8;
        }

        .tombol-daftar {
            background-color: white;
            color: #0f172a;
            padding: 1.2rem 3rem;
            border-radius: 12px;
            font-weight: 800;
            text-decoration: none;
            transition: 0.3s;
            font-size: 1.1rem;
            text-transform: uppercase;
        }

        .tombol-daftar:hover {
            background-color: #22c55e;
            color: white;
            transform: scale(1.05);
        }

        /* Fitur Section */
        .fitur-section {
            padding: 80px 5%;
            background-color: #0f172a;
        }

        .container-fitur {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .kartu-fitur {
            background: rgba(255, 255, 255, 0.03);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }

        .kartu-fitur:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: #22c55e;
            transform: translateY(-10px);
        }

        .kartu-fitur .icon { font-size: 3rem; margin-bottom: 20px; }

        .kartu-fitur h3 { font-size: 1.5rem; margin-bottom: 15px; font-weight: bold; }

        .kartu-fitur p { color: #94a3b8; line-height: 1.6; }

        /* Responsive */
        @media (max-width: 768px) {
            .judul-besar { font-size: 2.5rem; }
            .navigasi { flex-direction: column; gap: 20px; }
        }
    </style>
</x-app-layout>