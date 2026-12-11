<x-guest-layout>
    <div class="auth-container">
        <div class="auth-visual">
            <div class="overlay"></div>
            <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=2070" alt="Fitness Motivation">
            <div class="auth-text">
                <h2 class="logo-text">Smart<span>Fitness.</span></h2>
                <p>Disiplin adalah jembatan antara cita-cita dan pencapaian. Mari lanjut berlatih!</p>
            </div>
        </div>

        <div class="auth-form-section">
            <div class="form-card">
                <h3>Selamat Datang Kembali!</h3>
                <p class="sub-text">Silakan masukkan akun kamu untuk melanjutkan.</p>

                <x-auth-session-status class="mb-4 text-green-500 text-sm" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="input-group">
                        <label for="email">Alamat Email</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="email@contoh.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-xs" />
                    </div>

                    <div class="input-group">
                        <div class="flex-label">
                            <label for="password">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">Lupa Password?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password...">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-xs" />
                    </div>

                    <div class="remember-me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <label for="remember_me">Ingat saya di perangkat ini</label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Masuk Sekarang</button>
                        <a href="{{ route('register') }}" class="link-secondary">Belum punya akun? Daftar Gratis</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Container Utama */
        .auth-container {
            display: flex;
            min-height: 100vh;
            background-color: #0f172a;
            font-family: 'Montserrat', sans-serif;
        }

        /* Bagian Visual Kiri */
        .auth-visual {
            flex: 1.2;
            position: relative;
            display: none;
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
            background: linear-gradient(to right, rgba(15, 23, 42, 0.95), rgba(34, 197, 94, 0.2));
            z-index: 2;
        }

        .auth-text {
            position: absolute;
            top: 50%;
            left: 10%;
            transform: translateY(-50%);
            color: white;
            z-index: 10;
            max-width: 450px;
        }

        .logo-text { font-size: 3rem; font-weight: 900; margin-bottom: 1rem; }
        .logo-text span { color: #22c55e; }

        /* Bagian Form Kanan */
        .auth-form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: #0f172a;
        }

        .form-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.03);
            padding: 2.5rem;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .form-card h3 { color: white; font-size: 1.8rem; font-weight: 800; margin-bottom: 0.5rem; }
        .sub-text { color: #94a3b8; margin-bottom: 2.5rem; font-size: 0.95rem; }

        .input-group { margin-bottom: 1.5rem; }
        .flex-label { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; }
        .input-group label { color: #cbd5e1; font-size: 0.85rem; font-weight: 600; }
        
        .input-group input {
            width: 100%;
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid #334155;
            padding: 0.9rem 1.2rem;
            border-radius: 12px;
            color: white;
            outline: none;
            transition: 0.3s ease;
        }

        .input-group input:focus { 
            border-color: #22c55e; 
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.15);
        }

        /* Remember Me & Forgot Password */
        .remember-me { display: flex; align-items: center; margin-bottom: 2rem; }
        .remember-me input { width: 16px; height: 16px; accent-color: #22c55e; cursor: pointer; }
        .remember-me label { color: #94a3b8; font-size: 0.85rem; margin-left: 10px; cursor: pointer; }

        .forgot-link { color: #22c55e; font-size: 0.8rem; text-decoration: none; font-weight: 600; }
        .forgot-link:hover { text-decoration: underline; }

        /* Actions */
        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            padding: 1.1rem;
            border-radius: 12px;
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            margin-bottom: 1.5rem;
            font-size: 1rem;
            box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3);
        }

        .btn-primary:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 15px 20px -5px rgba(34, 197, 94, 0.4);
        }
        
        .link-secondary {
            display: block;
            text-align: center;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .link-secondary:hover { color: white; }
    </style>
</x-guest-layout>