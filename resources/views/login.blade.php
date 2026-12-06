<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#101D35">

    <title>Login | RS ANDALUCIA</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

        :root {
            --navy: #101D35;
            --navy-light: #243A5B;
            --ivory: #F6F3EC;
            --gold: #D6AD42;
            --red: #B64A3A;
            --white: #FFFFFF;
            --muted: #7A8492;
            --border: #E7E8EA;
            --success-bg: #EAF5EE;
            --success-text: #237447;
            --shadow: 0 18px 55px rgba(16, 29, 53, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy);
            background:
                radial-gradient(circle at top left, rgba(214, 173, 66, 0.10), transparent 30%),
                var(--ivory);
            font-family: 'DM Sans', sans-serif;
        }

        .wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
        }

        /* BRAND PANEL */

        .brand-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 44px;
            color: var(--white);
            background:
                radial-gradient(circle at 85% 15%, rgba(214, 173, 66, 0.13), transparent 27%),
                var(--navy);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 40px;
            color: var(--navy);
            background: var(--gold);
            border-radius: 10px;
            font-size: 26px;
            font-weight: 700;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            margin-top: 4px;
            color: #B9C2D0;
            font-size: 9px;
            letter-spacing: 1.1px;
        }

        .brand-content {
            margin: 55px 0;
        }

        .brand-content .eyebrow {
            margin-bottom: 20px;
            color: var(--gold);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.2px;
        }

        .brand-content h1 {
            font-size: clamp(32px, 4vw, 42px);
            font-weight: 600;
            line-height: 1.16;
            letter-spacing: -1.7px;
        }

        .brand-content h1 span {
            color: var(--gold);
        }

        .brand-content p {
            max-width: 340px;
            margin-top: 19px;
            color: #C1CAD6;
            font-size: 13px;
            line-height: 1.85;
        }

        .roles {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 25px;
        }

        .role {
            padding: 8px 11px;
            color: var(--white);
            background: #244B85;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.7px;
        }

        .role:nth-child(2) {
            background: var(--red);
        }

        .role:nth-child(3) {
            color: var(--navy);
            background: var(--gold);
        }

        .brand-footer {
            padding-top: 19px;
            border-top: 1px solid #39465B;
            color: #AEB9C9;
            font-size: 9px;
            letter-spacing: 0.7px;
        }

        /* LOGIN PANEL */

        .login-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 58px 48px;
        }

        .login-heading {
            margin-bottom: 32px;
        }

        .login-heading .eyebrow {
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.9px;
        }

        .login-heading h2 {
            font-size: 29px;
            font-weight: 600;
            letter-spacing: -1px;
        }

        .login-heading p {
            margin-top: 10px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-success {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 22px;
            padding: 13px 14px;
            color: var(--success-text);
            background: var(--success-bg);
            border: 1px solid #D6EBDD;
            border-radius: 7px;
            font-size: 11px;
            line-height: 1.6;
        }

        .alert-error {
            margin-bottom: 20px;
            padding: 12px 14px;
            color: var(--red);
            background: #FBEEEC;
            border: 1px solid #F0D8D4;
            border-radius: 7px;
            font-size: 11px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 11px;
            font-weight: 700;
        }

        input {
            width: 100%;
            height: 47px;
            padding: 0 14px;
            color: var(--navy);
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(16, 29, 53, 0.07);
        }

        input::placeholder {
            color: #A0A6AF;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 88px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 11px;
            transform: translateY(-50%);
            padding: 6px;
            color: var(--muted);
            background: transparent;
            border: 0;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .toggle-password:hover {
            color: var(--navy);
        }

        .field-error {
            margin-top: 7px;
            color: var(--red);
            font-size: 10px;
            line-height: 1.5;
        }

        .login-button {
            width: 100%;
            height: 48px;
            margin-top: 4px;
            color: var(--white);
            background: var(--navy);
            border: 0;
            border-radius: 6px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .login-button:hover {
            background: var(--navy-light);
        }

        .login-button:active {
            transform: translateY(1px);
        }

        .login-footer {
            margin-top: 27px;
            color: var(--muted);
            text-align: center;
            font-size: 10px;
            line-height: 1.9;
        }

        .register-link {
            color: var(--navy);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            color: #A47B19;
            text-decoration: underline;
        }

        .footer-note {
            margin-top: 9px;
            font-size: 9px;
        }

        /* RESPONSIVE */

        @media (max-width: 750px) {
            body {
                padding: 16px;
                align-items: flex-start;
            }

            .wrapper {
                max-width: 520px;
                min-height: auto;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                min-height: 270px;
                padding: 28px;
            }

            .brand-content {
                margin: 34px 0;
            }

            .brand-content h1 {
                font-size: 32px;
            }

            .brand-content p {
                max-width: 100%;
            }

            .brand-footer {
                padding-top: 15px;
            }

            .login-panel {
                padding: 38px 28px;
            }
        }

        @media (max-width: 380px) {
            .brand-panel {
                padding: 23px;
            }

            .login-panel {
                padding: 32px 22px;
            }

            .login-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- BRAND PANEL -->
    <section class="brand-panel">
        <div class="brand">
            <div class="brand-icon" aria-hidden="true">+</div>

            <div>
                <div class="brand-name">RS ANDALUCIA</div>
                <div class="brand-subtitle">MEDICAL INFORMATION SYSTEM</div>
            </div>
        </div>

        <div class="brand-content">
            <div class="eyebrow">HEALTHCARE MANAGEMENT</div>

            <h1>
                Healthcare,<br>
                <span>Connected.</span>
            </h1>

            <p>
                Sistem informasi terintegrasi untuk pengelolaan
                resep dokter, persediaan obat, dan pelayanan pasien.
            </p>

            <div class="roles" aria-label="Modul sistem">
                <div class="role">DOCTOR</div>
                <div class="role">PHARMACY</div>
                <div class="role">PATIENT</div>
            </div>
        </div>

        <div class="brand-footer">
            © 2026 RS ANDALUCIA. ALL RIGHTS RESERVED.
        </div>
    </section>

    <!-- LOGIN PANEL -->
    <section class="login-panel">

        @if (session('success'))
            <div class="alert-success" role="status">
                <span aria-hidden="true">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="login-heading">
            <div class="eyebrow">MEDICAL INFORMATION SYSTEM</div>
            <h2>Welcome back.</h2>
            <p>
                Silakan masuk menggunakan akun yang telah
                terdaftar pada sistem.
            </p>
        </div>

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <!-- EMAIL -->
            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="username"
                    inputmode="email"
                    required
                    autofocus
                    aria-describedby="email-error"
                    @if ($errors->has('email')) aria-invalid="true" @endif
                >

                @error('email')
                    <div class="field-error" id="email-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                        aria-describedby="password-error"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Lihat password"
                        aria-pressed="false"
                    >
                        Lihat
                    </button>
                </div>

                @error('password')
                    <div class="field-error" id="password-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="login-button">
                Sign In <span aria-hidden="true">→</span>
            </button>
        </form>

        <div class="login-footer">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="register-link">
                Daftar sebagai Pasien
            </a>

            <div class="footer-note">
                RS ANDALUCIA Medical Information System
            </div>
        </div>

    </section>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    if (passwordInput && togglePassword) {
        togglePassword.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            togglePassword.textContent = isHidden ? 'Sembunyikan' : 'Lihat';

            togglePassword.setAttribute(
                'aria-pressed',
                isHidden ? 'true' : 'false'
            );

            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Lihat password'
            );
        });
    }
</script>

</body>
</html>
