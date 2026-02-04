<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - Trans19 Adventure</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --primary-teal: #0A0A0A;
            --accent-orange: #ff7e1a;
            --bg-gray: #e5e5e5;
            --text-white: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.7);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body, html {
            height: 100%;
            overflow: hidden;
            font-size: 14px;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 100vh;
            width: 100%;
        }

        /* Left Section: Form */
        .form-section {
            background-color: var(--primary-teal);
            padding: 3rem 10% 2rem 10%;
            display: flex;
            flex-direction: column;
            color: var(--text-white);
            position: relative;
            overflow-y: auto; /* Allow scroll if still too small */
        }

        .logo-box {
            width: auto;
            height: 45px;
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
        }

        .logo-box img {
            height: 100%;
            object-fit: contain;
        }

        .header-content {
            margin-bottom: 2rem;
        }

        .header-content h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
            letter-spacing: -0.5px;
        }

        .header-content p {
            font-size: 0.95rem;
            line-height: 1.5;
            color: var(--text-muted);
            max-width: 400px;
        }

        .login-form {
            width: 100%;
            max-width: 450px;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.6rem;
            font-size: 1rem;
            font-weight: 500;
        }

        .input-container {
            position: relative;
            width: 100%;
        }

        .form-control {
            width: 100%;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 0.9rem 1.1rem;
            color: white;
            font-size: 0.95rem;
            transition: var(--transition);
            outline: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-control:focus {
            border-color: var(--accent-orange);
            background: rgba(255, 255, 255, 0.05);
        }

        .password-toggle {
            position: absolute;
            right: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: white;
        }

        .extra-links {
            text-align: right;
            margin-top: -0.5rem;
            margin-bottom: 2rem;
        }

        .forgot-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .forgot-link:hover {
            color: white;
        }

        .login-btn {
            width: 100%;
            background-color: var(--accent-orange);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.9rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(255, 126, 26, 0.2);
        }

        .login-btn:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 126, 26, 0.3);
        }

        .terms-text {
            margin-top: auto;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
            line-height: 1.6;
            max-width: 450px;
        }

        .terms-text a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Added a stunning hero image for adventure feel */
        .visual-section {
            position: relative;
            overflow: hidden;
            height: 100%;
            width: 100%;
            background-color: #f0f0f0;
        }

        .visual-section img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            z-index: 0;
        }

        .visual-section::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(10, 10, 10, 0.4) 0%, rgba(255, 126, 26, 0.1) 100%);
            pointer-events: none;
            z-index: 1;
        }

        .back-to-home {
            position: absolute;
            top: 2rem;
            right: 2rem;
            background: white;
            color: var(--primary-teal);
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: var(--transition);
            z-index: 10;
        }

        .back-to-home:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }
            .visual-section {
                display: none;
            }
            .form-section {
                padding: 4rem 5%;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <!-- Form Section -->
        <div class="form-section">
            <div class="logo-box">
                <img src="/images/logo.png" alt="Logo">
            </div>

            <div class="header-content">
                <h1>Masuk Akun</h1>
                @if(request()->query('redirect') || session()->has('url.intended'))
                    <p style="color: var(--accent-orange); font-weight: 600;">Silakan masuk atau daftar terlebih dahulu untuk melakukan pemesanan.</p>
                @else
                    <p>Pastikan Anda menggunakan email dan password yang benar untuk masuk ke HNY.</p>
                @endif
            </div>

            <div class="login-form">
                @if ($errors->any())
                    <div style="background-color: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #ff868f; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach ($errors->all() as $error)
                                <li style="display: flex; align-items: center; gap: 8px;">
                                    <i data-lucide="alert-circle" style="width: 16px;"></i> {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('success'))
                    <div style="background-color: rgba(40, 167, 69, 0.1); border: 1px solid #28a745; color: #72cc85; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="check-circle" style="width: 16px;"></i> {{ session('success') }}
                        </div>
                    </div>
                @endif
                <form action="/login" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-container">
                            <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan Email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <div class="input-container">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                            <i data-lucide="eye" class="password-toggle" id="togglePassword"></i>
                        </div>
                    </div>

                    <div class="extra-links">
                        <a href="#" class="forgot-link">Lupa Kata Sandi?</a>
                    </div>

                    <button type="submit" class="login-btn">Masuk</button>
                    
                    <div style="margin-top: 1.5rem; font-size: 0.95rem; color: var(--text-muted); text-align: center;">
                        Belum punya akun? <a href="{{ route('register') }}" style="color: var(--accent-orange); text-decoration: none; font-weight: 600;">Daftar</a>
                    </div>
                </form>
            </div>

            <div class="terms-text">
                Dengan membuat akun Anda atau masuk, Anda setuju dengan <a href="#">Syarat dan Ketentuan</a> & <a href="#">Kebijakan Privasi</a> kami.
            </div>
        </div>

        <!-- Visual Section -->
        <div class="visual-section">
            <img src="/images/login-hero.png" alt="Adventure Background">
            <a href="/" class="back-to-home">
                <i data-lucide="home" style="width: 18px;"></i>
                Beranda
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Password Toggle Logic
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            if (type === 'text') {
                this.setAttribute('data-lucide', 'eye-off');
            } else {
                this.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        });
    </script>
</body>
</html>
