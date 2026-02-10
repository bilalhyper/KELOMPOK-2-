<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Trans19 Adventure</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg-dark: #0A0A0A;
            --text-white: #ffffff;
            --text-muted: #a3a3a3;
            --accent-orange: #F97316;
            --input-bg: transparent;
            --input-border: #262626;
            --bg-right: #d9d9d9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body,
        html {
            height: 100%;
            width: 100%;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 45% 55%;
            height: 100vh;
            width: 100%;
        }

        /* Left Section: Form */
        .form-section {
            background-color: var(--bg-dark);
            padding: 2rem 8%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--text-white);
            position: relative;
        }

        .logo-box {
            margin-bottom: 2rem;
        }

        .logo-box img {
            height: 80px;
            object-fit: contain;
        }

        .header-content {
            margin-bottom: 2rem;
        }

        .header-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--text-white);
        }

        .header-content p {
            font-size: 1rem;
            line-height: 1.5;
            color: var(--text-muted);
            font-weight: 300;
        }

        .login-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 1rem;
            font-weight: 400;
            color: var(--text-white);
        }

        .input-container {
            position: relative;
            width: 100%;
        }

        .form-control {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 4px;
            padding: 1rem;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: #525252;
        }

        .form-control:focus {
            border-color: var(--accent-orange);
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #525252;
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
            background-color: var(--accent-orange);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 1rem;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.3s ease;
            margin-bottom: 1rem;
            margin-top: 1rem;
        }

        .login-btn:hover {
            opacity: 0.9;
        }

        .btn-link-login {
            color: white;
            font-weight: 600;
            text-decoration: none;
            /* Making the 'masuk' text white bold as in design if possible, or just plain text at the bottom */
        }

        .have-account-text {
            text-align: right;
            margin-bottom: 1.5rem;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .have-account-text a {
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-text {
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.5;
            margin-top: 2rem;
        }

        .footer-text a {
            color: var(--text-muted);
            text-decoration: underline;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        /* Adjustments for the expanded form */
        .form-section {
            padding: 1.5rem 8%;
            justify-content: flex-start;
            overflow-y: auto;
        }

        .header-content {
            margin-bottom: 1.5rem;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23525252' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.2rem;
        }

        select.form-control option {
            background-color: var(--bg-dark);
            color: white;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .visual-section {
                display: none;
            }

            .form-section {
                padding: 3rem 5%;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: span 1;
            }
        }

        .back-to-home {
            position: absolute;
            top: 2rem;
            right: 2rem;
            background: white;
            color: #0A0A0A;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            z-index: 10;
        }

        .back-to-home:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Fix for Chrome/Edge Autofill background color */
        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus,
        .form-control:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px var(--bg-dark) inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <!-- Form Section -->
        <div class="form-section">
            <div class="logo-box">
                <img src="/images/logo.png" alt="Trans19 Logo">
            </div>

            <div class="header-content">
                <h1>Daftar Akun</h1>
                <p>Pastikan Anda membuat email dan password<br>yang benar untuk masuk ke HNY.</p>
            </div>

            <div class="login-form">
                @if ($errors->any())
                    <div
                        style="background-color: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #ff868f; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="name">Nama Lengkap</label>
                            <div class="input-container">
                                <input type="text" id="name" name="name" class="form-control"
                                    placeholder="Masukkan Nama Lengkap" value="{{ old('name') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-container">
                                <input type="email" id="email" name="email" class="form-control"
                                    placeholder="Masukkan Email" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone">Nomor HP</label>
                            <div class="input-container">
                                <input type="text" id="phone" name="phone" class="form-control"
                                    placeholder="Contoh: +62812..." value="{{ old('phone') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="birth_date">Tanggal Lahir</label>
                            <div class="input-container">
                                <input type="date" id="birth_date" name="birth_date" class="form-control"
                                    value="{{ old('birth_date') }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="gender">Jenis Kelamin</label>
                            <div class="input-container">
                                <select id="gender" name="gender" class="form-control">
                                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label for="id_number">Nomor KTP/SIM</label>
                            <div class="input-container">
                                <input type="text" id="id_number" name="id_number" class="form-control"
                                    placeholder="Masukkan nomor identitas" value="{{ old('id_number') }}">
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label for="address">Alamat Lengkap</label>
                            <div class="input-container">
                                <textarea id="address" name="address" class="form-control"
                                    placeholder="Masukkan alamat lengkap">{{ old('address') }}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Kata Sandi</label>
                            <div class="input-container">
                                <input type="password" id="password" name="password" class="form-control"
                                    placeholder="Masukkan kata sandi" required>
                                <i data-lucide="eye" class="password-toggle" id="togglePassword"></i>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                            <div class="input-container">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control" placeholder="Konfirmasi kata sandi" required>
                                <i data-lucide="eye" class="password-toggle" id="toggleConfirmPassword"></i>
                            </div>
                        </div>
                    </div>

                    <div class="have-account-text" style="margin-top: 1rem;">
                        Saya sudah punya akun? <a href="{{ route('login') }}">masuk</a>
                    </div>

                    <button type="submit" class="login-btn">Daftar Akun</button>

                </form>

                <div class="footer-text">
                    Dengan membuat akun Anda atau masuk, Anda setuju dengan <a href="#">Syarat dan Ketentuan</a> & <a
                        href="#">Kebijakan Privasi</a> kami
                </div>
            </div>
        </div>

        <!-- Visual Section -->
        <div class="visual-section">
            <img src="/images/login-hero.png" alt="Adventure Background"
                style="width: 100%; height: 100%; object-fit: cover;">
            <a href="/" class="back-to-home">
                <i data-lucide="home" style="width: 18px;"></i>
                Beranda
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Password Toggle Logic
        function setupToggle(toggleId, inputId) {
            const toggle = document.querySelector(toggleId);
            const input = document.querySelector(inputId);

            if (toggle && input) {
                toggle.addEventListener('click', function (e) {
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);

                    // Always eye icon in design, but good UX to toggle. 
                    // Design shows eye icon.
                });
            }
        }

        setupToggle('#togglePassword', '#password');
        setupToggle('#toggleConfirmPassword', '#password_confirmation');
    </script>
</body>

</html>