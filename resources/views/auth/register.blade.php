<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Trans19 Adventure</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --teal: #0d3d41;
            --orange: #f57c00;
            --gray-bg: #d9d9d9;
            --text-white: #ffffff;
            --input-bg: rgba(255, 255, 255, 0.05);
            --input-border: #1a4d52;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--gray-bg);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-container {
            display: flex;
            width: 90%;
            max-width: 1200px;
            height: 90vh;
            background: white;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .auth-left {
            flex: 1;
            background-color: var(--teal);
            color: var(--text-white);
            padding: 5rem 6rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            overflow-y: auto;
        }

        .auth-right {
            flex: 1;
            background-color: var(--gray-bg);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-box {
            width: 50px;
            height: 50px;
            background-color: var(--orange);
            border-radius: 8px;
            margin-bottom: 4rem;
            flex-shrink: 0;
            box-shadow: 0 5px 15px rgba(245, 124, 0, 0.3);
        }

        .auth-form-wrapper {
            max-width: 440px;
            width: 100%;
        }

        h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }

        p.sub-title {
            font-size: 1rem;
            color: rgba(255,255,255,0.6);
            margin-bottom: 3rem;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        input {
            width: 100%;
            padding: 0.8rem 1rem;
            background-color: transparent;
            border: 1px solid var(--input-border);
            border-radius: 4px;
            color: white;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--orange);
            background-color: rgba(255,255,255,0.05);
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            cursor: pointer;
            color: rgba(255,255,255,0.5);
            width: 18px;
            height: 18px;
        }

        .login-link {
            display: block;
            text-align: right;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            margin-top: 0.5rem;
        }

        .login-link b {
            color: white;
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background-color: var(--orange);
            border: none;
            border-radius: 4px;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1.5rem;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background-color: #e67000;
            transform: translateY(-2px);
        }

        .auth-footer {
            margin-top: 1.5rem;
            font-size: 0.7rem;
            line-height: 1.6;
            color: rgba(255,255,255,0.5);
        }

        .auth-footer a {
            color: var(--text-white);
            text-decoration: underline;
        }

        .placeholder-img {
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1591637333184-19aa84b3e01f?q=80&w=1200&auto=format&fit=crop') center/cover;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .auth-right {
                display: none;
            }
            .auth-container {
                width: 100%;
                height: 100vh;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="logo-box" style="background: none; box-shadow: none;">
                <img src="{{ asset('images/logo.png') }}" alt="Trans19 Logo" style="width: 100px; height: auto;">
            </div>
            
            <div class="auth-form-wrapper">
                <h1>Buat Akun Saya</h1>
                <p class="sub-title">Pastikan Anda membuat email dan password yang benar untuk masuk ke Trans19.</p>

                <form action="#">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" placeholder="Masukkan Email">
                    </div>

                    <div class="form-group">
                        <label>Kata Sandi</label>
                        <div class="input-wrapper">
                            <input type="password" placeholder="Masukkan kata sandi">
                            <i data-lucide="eye" class="password-toggle"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Kata Sandi</label>
                        <div class="input-wrapper">
                            <input type="password" placeholder="Konfirmasi kata sandi">
                            <i data-lucide="eye" class="password-toggle"></i>
                        </div>
                        <a href="/login" class="login-link">Saya sudah punya akun? <b>masuk</b></a>
                    </div>

                    <button type="submit" class="btn-submit">Buat Akun Saya</button>
                </form>

                <div class="auth-footer">
                    Dengan membuat akun Anda atau masuk, Anda setuju dengan <a href="#">Syarat dan Ketentuan</a> & <a href="#">Kebijakan Privasi</a> kami
                </div>
            </div>
        </div>
        <div class="auth-right">
            <div class="placeholder-img"></div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
