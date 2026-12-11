<x-guest-layout>
    <div class="auth-container">
        <div class="auth-visual">
            <div class="overlay"></div>
            <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=2070" alt="Gym">
            <div class="auth-text">
                <h2 class="logo-text">Smart<span>Fitness.</span></h2>
                <p>Mulai perjalanan sehatmu hari ini dan capai target maksimalmu.</p>
            </div>
        </div>

        <div class="auth-form-section">
            <div class="form-card">
                <h3>Buat Akun Baru</h3>
                <p class="sub-text">Silakan isi data diri kamu untuk mendaftar.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="input-group">
                        <label for="name">Nama Lengkap</label>
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus placeholder="Masukkan nama...">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="input-group">
                        <label for="email">Alamat Email</label>
                        <input id="email" type="email" name="email" :value="old('email')" required placeholder="email@contoh.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="input-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="input-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Daftar Sekarang</button>
                        <a href="{{ route('login') }}" class="link-secondary">Sudah punya akun? Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Sembunyikan Header/Nav bawaan jika ada */
        .auth-container {
            display: flex;
            min-height: 100vh;
            background-color: #0f172a;
            font-family: 'Montserrat', sans-serif;
        }

        /* Bagian Visual Kiri */
        .auth-visual {
            flex: 1;
            position: relative;
            display: none; /* Sembunyi di HP */
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .auth-visual { display: block; }
        }

        .auth-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .auth-visual .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, rgba(15, 23, 42, 0.9), rgba(34, 197, 94, 0.3));
        }

        .auth-text {
            position: absolute;
            bottom: 10%;
            left: 10%;
            color: white;
            z-index: 10;
            max-width: 400px;
        }

        .logo-text { font-size: 2.5rem; font-weight: 900; margin-bottom: 1rem; }
        .logo-text span { color: #22c55e; }

        /* Bagian Form Kanan */
        .auth-form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .form-card {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.03);
            padding: 2.5rem;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .form-card h3 { color: white; font-size: 1.8rem; font-weight: 700; margin-bottom: 0.5rem; }
        .sub-text { color: #94a3b8; margin-bottom: 2rem; font-size: 0.9rem; }

        .input-group { margin-bottom: 1.5rem; }
        .input-group label { display: block; color: #cbd5e1; margin-bottom: 0.5rem; font-size: 0.85rem; }
        
        .input-group input {
            width: 100%;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid #334155;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            color: white;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus { border-color: #22c55e; box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.2); }

        .btn-primary {
            width: 100%;
            background: #22c55e;
            color: white;
            padding: 1rem;
            border-radius: 10px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            margin-bottom: 1.5rem;
        }

        .btn-primary:hover { background: #16a34a; transform: translateY(-2px); }
        
        .link-secondary {
            display: block;
            text-align: center;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .link-secondary:hover { color: white; }
    </style>
</x-guest-layout>