<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SIMONEV Diskominfo Kota Tomohon</title>
    
    <!-- Google Fonts & Bootstrap Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background-color: #0F172A;
            color: #FFFFFF;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 20px;
            /* BACKGROUND LOKAL GEDUNG DISKOMINFO TOMOHON */
            background: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.85)), url('{{ asset("images/Gedung Diskominfo Tomohon dalam Harmoni Digital.png") }}') center/cover no-repeat fixed;
            overflow: hidden;
        }

        /* KARTU FORM LOGIN DENGAN TRANSISI HALUS */
        .auth-card {
            background: rgba(255, 255, 255, 0.98);
            color: #1E293B;
            width: 100%;
            max-width: 420px;
            padding: 36px;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            animation: zoomInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            position: relative;
            z-index: 2;
        }

        @keyframes zoomInUp {
            0% {
                opacity: 0;
                transform: translateY(40px) scale(0.92);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .auth-card h2 {
            font-size: 22px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 6px;
            text-align: center;
        }

        .auth-card p {
            font-size: 13px;
            color: #64748B;
            text-align: center;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #CBD5E1;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
            transform: translateY(-1px);
        }

        .btn-submit-login {
            width: 100%;
            background: #2563EB;
            color: #FFFFFF;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        .btn-submit-login:hover {
            background: #1D4ED8;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45);
        }

        .auth-footer-links {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #64748B;
        }

        .auth-footer-links a {
            color: #2563EB;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-footer-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <!-- KARTU FORM LOGIN -->
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 14px;">
            <img src="{{ asset('images/Kota Tomohon.jpeg') }}" style="width: 50px; height: auto;" onerror="this.style.display='none';">
        </div>
        <h2>Selamat Datang</h2>
        <p>Silakan masuk untuk melanjutkan ke sistem</p>

        @if (session('status'))
            <div style="background: #D1FAE5; color: #059669; padding: 10px; border-radius: 8px; font-size: 12px; margin-bottom: 16px; text-align: center; font-weight: 700;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="form-group">
                <label for="email">Alamat Email / Username</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@instansi.go.id">
                @error('email')
                    <span style="color: #DC2626; font-size: 11px; font-weight: 700; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
                @error('password')
                    <span style="color: #DC2626; font-size: 11px; font-weight: 700; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; font-size: 12px; margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; color: #475569;">
                    <input type="checkbox" name="remember" id="remember_me" style="accent-color: #2563EB;"> Ingat Saya
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="color: #2563EB; font-weight: 700; text-decoration: none;">Lupa Sandi?</a>
                @endif
            </div>

            <button type="submit" class="btn-submit-login">
                Masuk &rarr;
            </button>
        </form>

        <div class="auth-footer-links">
            <a href="{{ url('/') }}">&larr; Kembali ke Halaman Utama</a>
        </div>
    </div>

</body>
</html>