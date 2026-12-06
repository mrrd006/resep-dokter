
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Pasien | RS ANDALUCIA</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

        :root {
            --navy: #101D35;
            --ivory: #F6F3EC;
            --gold: #D6AD42;
            --red: #B64A3A;
            --white: #FFFFFF;
            --muted: #7A8492;
            --border: #E7E8EA;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--ivory);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            color: var(--navy);
        }

        .wrapper {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 0.85fr 1.15fr;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        /* BRAND PANEL */

        .brand-panel {
            background: var(--navy);
            color: white;
            padding: 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: var(--gold);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            font-size: 25px;
            font-weight: 600;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #B9C2D0;
            margin-top: 3px;
            letter-spacing: 0.7px;
        }

        .brand-content {
            margin: 45px 0;
        }

        .eyebrow {
            font-size: 10px;
            letter-spacing: 1.8px;
            margin-bottom: 13px;
        }

        .brand-content .eyebrow {
            color: var(--gold);
        }

        .brand-content h1 {
            font-size: 37px;
            line-height: 1.2;
            font-weight: 600;
            letter-spacing: -1.5px;
        }

        .brand-content h1 span {
            color: var(--gold);
        }

        .brand-content p {
            color: #C1CAD6;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 18px;
        }

        .roles {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .role {
            font-size: 10px;
            padding: 8px 12px;
            border-radius: 4px;
            color: white;
            background: #244B85;
        }

        .role:nth-child(2) {
            background: var(--red);
        }

        .role:nth-child(3) {
            background: var(--gold);
            color: var(--navy);
        }

        .brand-footer {
            padding-top: 20px;
            border-top: 1px solid #39465B;
            font-size: 10px;
            color: #AEB9C9;
        }

        /* REGISTER PANEL */

        .register-panel {
            padding: 40px 45px;
        }

        .register-heading {
            margin-bottom: 25px;
        }

        .register-heading .eyebrow {
            color: var(--muted);
        }

        .register-heading h2 {
            font-size: 27px;
            font-weight: 600;
            letter-spacing: -0.8px;
        }

        .register-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
        }

        .form-group {
            margin-bottom: 16px;
            min-width: 0;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 5px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            background: white;
            color: var(--navy);
            transition: border 0.2s;
        }

        input, select {
            height: 43px;
        }

        textarea {
            min-height: 75px;
            padding: 12px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--navy);
        }

        input::placeholder,
        textarea::placeholder {
            color: #A0A6AF;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 85px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted);
            font-size: 10px;
            font-family: inherit;
            cursor: pointer;
        }

        .error {
            color: var(--red);
            font-size: 11px;
            margin-top: 6px;
        }

        .register-button {
            width: 100%;
            height: 47px;
            border: none;
            border-radius: 5px;
            background: var(--navy);
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 5px;
        }

        .register-button:hover {
            background: #243A5B;
        }

        .register-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 11px;
            color: var(--muted);
            line-height: 1.8;
        }

        .register-footer a {
            color: var(--navy);
            font-weight: 700;
            text-decoration: none;
        }

        .register-footer a:hover {
            color: var(--gold);
        }

        .required-note {
            font-size: 10px;
            color: var(--muted);
            margin-bottom: 15px;
        }

        @media(max-width: 750px) {
            body {
                padding: 15px;
            }

            .wrapper {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 28px;
                min-height: 280px;
            }

            .brand-content {
                margin: 30px 0;
            }

            .brand-content h1 {
                font-size: 30px;
            }

            .register-panel {
                padding: 30px 25px;
            }
        }

        @media(max-width: 450px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- BRAND PANEL -->

    <section class="brand-panel">

        <div class="brand">
            <div class="brand-icon">+</div>

            <div>
                <div class="brand-name">RS ANDALUCIA</div>
                <div class="brand-subtitle">
                    MEDICAL INFORMATION SYSTEM
                </div>
            </div>
        </div>

        <div class="brand-content">

            <div class="eyebrow">
                PATIENT REGISTRATION
            </div>

            <h1>
                Your Health,<br>
                <span>Our Priority.</span>
            </h1>

            <p>
                Daftarkan diri Anda untuk mendapatkan
                akses layanan informasi kesehatan
                RS ANDALUCIA secara terintegrasi.
            </p>

            <div class="roles">
                <div class="role">DOCTOR</div>
                <div class="role">PHARMACY</div>
                <div class="role">PATIENT</div>
            </div>

        </div>

        <div class="brand-footer">
            © 2026 RS ANDALUCIA. ALL RIGHTS RESERVED.
        </div>

    </section>

    <!-- REGISTER PANEL -->

    <section class="register-panel">

        <div class="register-heading">

            <div class="eyebrow">
                NEW PATIENT ACCOUNT
            </div>

            <h2>Create Account.</h2>

            <p>
                Lengkapi informasi berikut untuk
                membuat akun pasien RS ANDALUCIA.
            </p>

        </div>

        <div class="required-note">
            * Seluruh kolom wajib diisi.
        </div>

        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="form-grid">

                <!-- NAMA -->

                <div class="form-group full-width">
                    <label for="name">Nama Lengkap</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="255"
                        autocomplete="name"
                        required
                    >

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- EMAIL -->

                <div class="form-group full-width">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                    >

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- TANGGAL LAHIR -->

                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>

                    <input
                        type="date"
                        id="tanggal_lahir"
                        name="tanggal_lahir"
                        value="{{ old('tanggal_lahir') }}"
                        max="{{ now()->toDateString() }}"
                        required
                    >

                    @error('tanggal_lahir')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- JENIS KELAMIN -->

                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>

                    <select
                        id="jenis_kelamin"
                        name="jenis_kelamin"
                        required
                    >
                        <option value="">Pilih jenis kelamin</option>

                        <option
                            value="Laki-laki"
                            {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}
                        >
                            Laki-laki
                        </option>

                        <option
                            value="Perempuan"
                            {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}
                        >
                            Perempuan
                        </option>
                    </select>

                    @error('jenis_kelamin')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- TELEPON -->

                <div class="form-group full-width">
                    <label for="no_telepon">Nomor Telepon</label>

                    <input
                        type="tel"
                        id="no_telepon"
                        name="no_telepon"
                        value="{{ old('no_telepon') }}"
                        placeholder="Contoh: 081234567890"
                        maxlength="20"
                        autocomplete="tel"
                        required
                    >

                    @error('no_telepon')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ALAMAT -->

                <div class="form-group full-width">
                    <label for="alamat">Alamat Lengkap</label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        placeholder="Masukkan alamat lengkap"
                        maxlength="1000"
                        autocomplete="street-address"
                        required
                    >{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <div class="error">{{ $message }}</div>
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
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                        >
                            Lihat
                        </button>

                    </div>

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- KONFIRMASI PASSWORD -->

                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password_confirmation"
                        >
                            Lihat
                        </button>

                    </div>
                </div>

            </div>

            <button type="submit" class="register-button">
                Create Patient Account →
            </button>

        </form>

        <div class="register-footer">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Sign In</a>
            <br>
            RS ANDALUCIA Medical Information System
        </div>

    </section>

</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(button => {

        button.addEventListener('click', function () {

            const input = document.getElementById(
                this.dataset.target
            );

            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';

            this.textContent = isHidden
                ? 'Sembunyikan'
                : 'Lihat';

        });

    });
</script>

</body>
</html>
