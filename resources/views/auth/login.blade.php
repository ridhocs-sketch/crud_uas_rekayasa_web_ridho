<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #0b5ed7 0%, #0a49b8 55%, #073891 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .login-split-card {
            position: relative;
            width: 100%;
            max-width: 900px;
            min-height: 500px;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            box-shadow: 0 24px 60px rgba(3, 24, 68, 0.35);
        }

        /* Panel Kiri Biru + Lingkaran */
        .login-left-panel {
            position: relative;
            background: linear-gradient(155deg, #0b63e5 0%, #0848b8 65%, #06358c 100%);
            color: #ffffff;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            z-index: 1;
        }

        .circle-decor {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .circle-main {
            width: 390px;
            height: 390px;
            top: -55px;
            left: -85px;
            background: radial-gradient(circle at 35% 30%, #1d75f8 0%, #0a4ab8 75%);
            z-index: -1;
        }

        .circle-bottom-left {
            width: 175px;
            height: 175px;
            bottom: -45px;
            left: -25px;
            background: radial-gradient(circle at 30% 30%, #247cff 0%, #0946b0 80%);
            box-shadow: 0 10px 25px rgba(2, 18, 54, 0.25);
            z-index: 2;
        }

        .circle-floating {
            width: 155px;
            height: 155px;
            bottom: 36px;
            right: -42px;
            background: radial-gradient(circle at 32% 28%, #3587ff 0%, #0b52cc 72%, #073891 100%);
            box-shadow: 0 14px 28px rgba(3, 24, 68, 0.28);
            z-index: 3;
        }

        .login-welcome-title {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            margin: 0 0 6px 0;
            text-transform: uppercase;
        }

        .login-headline {
            font-size: 0.92rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            opacity: 0.92;
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        .login-desc {
            font-size: 0.84rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.82);
            max-width: 300px;
            margin: 0;
        }

        /* Panel Kanan Form Putih */
        .login-right-panel {
            position: relative;
            background: #ffffff;
            padding: 46px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            z-index: 1;
        }

        .circle-corner-right {
            width: 130px;
            height: 130px;
            bottom: -52px;
            right: -42px;
            background: radial-gradient(circle at 30% 30%, #2b7fff 0%, #0b52cc 80%);
            opacity: 0.9;
            z-index: 0;
        }

        .login-form-title {
            font-size: 1.55rem;
            font-weight: 700;
            color: #18202c;
            margin: 0 0 6px 0;
        }

        .login-form-subtitle {
            font-size: 0.82rem;
            color: #7c8698;
            margin: 0 0 24px 0;
        }

        .input-pill-group {
            position: relative;
            margin-bottom: 14px;
        }

        .input-pill-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #18202c;
            font-size: 0.9rem;
            pointer-events: none;
        }

        .input-pill {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 999px;
            background-color: #f1f4f9;
            padding: 0 68px 0 42px;
            font-size: 0.88rem;
            color: #18202c;
            outline: none;
            transition: box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .input-pill:focus {
            background-color: #eaf0fa;
            box-shadow: 0 0 0 3px rgba(11, 94, 215, 0.18);
        }

        .btn-toggle-pass {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #0b5ed7;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            padding: 4px;
        }

        .btn-signin-pill {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(90deg, #0b5ed7 0%, #0847b3 100%);
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(11, 94, 215, 0.28);
            transition: transform 0.12s ease, opacity 0.15s ease;
        }

        .btn-signin-pill:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        .btn-outline-pill {
            display: block;
            width: 100%;
            height: 42px;
            line-height: 40px;
            text-align: center;
            border: 1.5px solid #0b5ed7;
            border-radius: 999px;
            background: #ffffff;
            color: #0b5ed7;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .btn-outline-pill:hover {
            background-color: #0b5ed7;
            color: #ffffff;
        }

        @media (max-width: 767.98px) {
            .login-split-card {
                grid-template-columns: 1fr;
                min-height: auto;
            }
            .login-left-panel {
                padding: 32px 26px;
            }
            .login-right-panel {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-split-card">
        <div class="login-left-panel">
            <div class="circle-decor circle-main"></div>
            <div class="circle-decor circle-bottom-left"></div>
            <div class="circle-decor circle-floating"></div>

            <h1 class="login-welcome-title">Welcome</h1>
            <div class="login-headline">Sistem Perpustakaan Digital</div>
            <p class="login-desc">
                Masuk ke panel admin untuk mengelola data buku, memperbarui koleksi, dan mencetak laporan PDF perpustakaan.
            </p>
        </div>

        <div class="login-right-panel">
            <div class="circle-decor circle-corner-right"></div>

            <h2 class="login-form-title">Sign in</h2>
            <p class="login-form-subtitle">Masuk menggunakan akun admin perpustakaan Anda</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" style="position: relative; z-index: 1;">
                @csrf

                <div class="input-pill-group">
                    <span class="input-pill-icon">&#128100;</span>
                    <input type="text"
                           name="username"
                           value="{{ old('username') }}"
                           class="input-pill"
                           placeholder="Username"
                           required
                           autofocus>
                </div>

                <div class="input-pill-group">
                    <span class="input-pill-icon">&#128274;</span>
                    <input id="passwordInput"
                           type="password"
                           name="password"
                           class="input-pill"
                           placeholder="Password"
                           required>
                    <button type="button" class="btn-toggle-pass" onclick="togglePassword()">SHOW</button>
                </div>

                <div class="d-flex justify-content-between align-items-center small mb-3 px-1" style="color: #7c8698;">
                    <label class="d-flex align-items-center gap-2 m-0" style="cursor: pointer;">
                        <input type="checkbox" name="remember" class="form-check-input m-0">
                        <span>Remember me</span>
                    </label>
                    <a href="{{ route('home') }}" class="text-decoration-none" style="color: #0b5ed7;">Kembali ke Beranda</a>
                </div>

                <button type="submit" class="btn-signin-pill mb-3">Sign in</button>

                <div class="text-center small mb-3" style="color: #8b94a6;">or</div>

                <a href="{{ route('koleksi') }}" class="btn-outline-pill">Lihat Koleksi Buku</a>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const btn = document.querySelector('.btn-toggle-pass');
            if (!input || !btn) return;

            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'HIDE';
            } else {
                input.type = 'password';
                btn.textContent = 'SHOW';
            }
        }
    </script>
</body>
</html>