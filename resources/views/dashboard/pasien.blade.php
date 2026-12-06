
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#173B63">

    <title>Dashboard Pasien | RS ANDALUCIA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #173B63;
            --navy-dark: #142E4B;
            --blue-light: #EDF4FA;
            --gold: #D6AD42;
            --ink: #26384C;
            --muted: #7A8999;
            --border: #E5EAF0;
            --surface: #F6F8FB;
            --white: #FFFFFF;
            --green: #27845B;
            --shadow: 0 8px 28px rgba(23, 59, 99, .055);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            background: var(--surface);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        /* HEADER */

        .header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }

        .header-inner {
            width: min(1150px, calc(100% - 40px));
            min-height: 72px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-icon {
            width: 41px;
            height: 41px;
            display: grid;
            place-items: center;
            background: var(--gold);
            color: var(--navy-dark);
            border-radius: 10px;
            font-size: 27px;
            font-weight: 800;
        }

        .brand-name {
            color: var(--navy-dark);
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-subtitle {
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
            letter-spacing: 1px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .navigation {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .navigation a {
            color: #64748B;
            font-size: 11px;
            font-weight: 600;
            transition: color .2s;
        }

        .navigation a:hover {
            color: var(--navy);
        }

        .account {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-left: 18px;
            border-left: 1px solid var(--border);
        }

        .avatar {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--blue-light);
            color: var(--navy);
            font-size: 13px;
            font-weight: 800;
        }

        .account-name {
            max-width: 135px;
            overflow: hidden;
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .account-role {
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
        }

        .logout {
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            color: var(--navy);
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: var(--blue-light);
        }

        /* MAIN */

        .container {
            width: min(1050px, calc(100% - 40px));
            margin: auto;
            padding: 34px 0 25px;
        }

        .breadcrumb {
            margin-bottom: 20px;
            color: var(--muted);
            font-size: 10px;
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        /* WELCOME */

        .welcome {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            overflow: hidden;
            padding: 34px;
            color: white;
            background:
                radial-gradient(circle at 90% 15%, rgba(214,173,66,.17), transparent 25%),
                linear-gradient(115deg, var(--navy-dark), var(--navy));
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            right: 9%;
            top: -150px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            box-shadow:
                0 0 0 22px rgba(255,255,255,.025),
                0 0 0 45px rgba(255,255,255,.02);
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 650px;
        }

        .eyebrow {
            color: #E8C96F;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.8px;
        }

        .welcome h1 {
            margin-top: 12px;
            font-size: clamp(25px, 4vw, 34px);
            font-weight: 700;
            letter-spacing: -.8px;
        }

        .welcome p {
            margin-top: 10px;
            color: #D3DFEA;
            font-size: 12px;
            line-height: 1.8;
        }

        .active-badge {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
            padding: 10px 13px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 8px;
            background: rgba(255,255,255,.08);
            color: #E6F4EB;
            font-size: 10px;
            font-weight: 600;
        }

        .active-dot {
            width: 7px;
            height: 7px;
            background: #72D19B;
            border-radius: 50%;
        }

        /* SECTION */

        .section {
            margin-top: 30px;
        }

        .section-heading {
            margin-bottom: 16px;
        }

        .section-heading h2 {
            color: var(--navy-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .section-heading p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        /* SERVICES */

        .services {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .service-card {
            display: block;
            min-height: 185px;
            padding: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(23,59,99,.025);
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }

        .service-card:hover {
            transform: translateY(-3px);
            border-color: #C5D5E5;
            box-shadow: var(--shadow);
        }

        .service-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: var(--blue-light);
            color: var(--navy);
            border-radius: 10px;
            font-size: 18px;
            font-weight: 800;
        }

        .service-card h3 {
            margin-top: 17px;
            color: var(--navy-dark);
            font-size: 13px;
            font-weight: 800;
        }

        .service-card p {
            margin-top: 7px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .service-action {
            display: inline-block;
            margin-top: 14px;
            color: var(--navy);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        /* PATIENT IDENTITY */

        .identity-card {
            overflow: hidden;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(23,59,99,.025);
        }

        .identity-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 23px;
            background: var(--navy);
            color: white;
        }

        .identity-label {
            color: #C6D6E6;
            font-size: 9px;
            letter-spacing: 1px;
        }

        .identity-number {
            margin-top: 7px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .identity-caption {
            margin-top: 5px;
            color: #C6D6E6;
            font-size: 9px;
        }

        .identity-symbol {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 11px;
            font-size: 22px;
        }

        .identity-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .identity-item {
            min-width: 0;
            padding: 19px 22px;
            border-right: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .identity-item:nth-child(3n) {
            border-right: 0;
        }

        .identity-item:nth-last-child(-n+3) {
            border-bottom: 0;
        }

        .identity-item.full {
            grid-column: 1 / -1;
            border-right: 0;
            border-bottom: 0;
        }

        .detail-label {
            color: var(--muted);
            font-size: 9px;
            font-weight: 600;
        }

        .detail-value {
            margin-top: 7px;
            color: var(--navy-dark);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .warning {
            margin-top: 13px;
            padding: 12px 14px;
            color: #855D14;
            background: #FFF8E8;
            border: 1px solid #F1E2BA;
            border-radius: 8px;
            font-size: 10px;
            line-height: 1.7;
        }

        /* FOOTER */

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 35px;
            padding-top: 17px;
            border-top: 1px solid var(--border);
            color: #8793A2;
            font-size: 9px;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {
            .services {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .identity-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .identity-item:nth-child(3n) {
                border-right: 1px solid var(--border);
            }

            .identity-item:nth-child(2n) {
                border-right: 0;
            }

            .identity-item:nth-last-child(-n+3) {
                border-bottom: 1px solid var(--border);
            }

            .identity-item:nth-last-child(-n+2) {
                border-bottom: 0;
            }
        }

        @media(max-width: 650px) {
            .header-inner {
                width: calc(100% - 30px);
                min-height: 67px;
            }

            .navigation {
                display: none;
            }

            .header-right {
                gap: 10px;
            }

            .account {
                padding-left: 0;
                border-left: 0;
            }

            .account-meta {
                display: none;
            }

            .container {
                width: calc(100% - 30px);
                padding-top: 24px;
            }

            .welcome {
                align-items: flex-start;
                flex-direction: column;
                padding: 27px 22px;
            }

            .welcome h1 {
                font-size: 26px;
            }

            .services {
                grid-template-columns: 1fr;
            }

            .service-card {
                min-height: 0;
            }

            .identity-grid {
                grid-template-columns: 1fr 1fr;
            }

            .identity-item {
                padding: 16px 13px;
            }

            .identity-item:nth-child(3n) {
                border-right: 1px solid var(--border);
            }

            .identity-item:nth-child(2n) {
                border-right: 0;
            }

            .identity-item:nth-last-child(-n+2) {
                border-bottom: 0;
            }

            .footer {
                flex-direction: column;
            }
        }

        @media(max-width: 390px) {
            .brand-name {
                font-size: 12px;
            }

            .identity-number {
                font-size: 19px;
            }

            .identity-grid {
                grid-template-columns: 1fr;
            }

            .identity-item,
            .identity-item:nth-child(3n),
            .identity-item:nth-child(2n) {
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .identity-item:last-child {
                border-bottom: 0;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="header-inner">

        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-icon">+</div>

            <div>
                <div class="brand-name">RS ANDALUCIA</div>
                <div class="brand-subtitle">PORTAL LAYANAN PASIEN</div>
            </div>
        </a>

        <div class="header-right">

            <nav class="navigation">
                <a href="#beranda">Beranda</a>
                <a href="#layanan">Layanan</a>
                <a href="#identitas">Identitas</a>
            </nav>

            <div class="account">
                <div class="avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="account-meta">
                    <div class="account-name">{{ $user->name }}</div>
                    <div class="account-role">Pasien</div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">Keluar</button>
            </form>

        </div>
    </div>
</header>


<main class="container" id="beranda">

    <div class="breadcrumb">
        RS ANDALUCIA / <strong>DASHBOARD PASIEN</strong>
    </div>


    <!-- SAMBUTAN -->

    <section class="welcome">

        <div class="welcome-content">

            <div class="eyebrow">PORTAL LAYANAN KESEHATAN</div>

            <h1>Selamat datang, {{ $user->name }}.</h1>

            <p>
                Selamat datang di portal pasien RS ANDALUCIA.
                Akses resep, informasi obat, dan riwayat pengobatan
                Anda melalui menu layanan yang tersedia.
            </p>

        </div>

        <div class="active-badge">
            <span class="active-dot"></span>
            Akun pasien aktif
        </div>

    </section>


    <!-- LAYANAN -->

    <section class="section" id="layanan">

        <div class="section-heading">
            <h2>Layanan Pasien</h2>

            <p>
                Pilih layanan yang ingin Anda akses.
            </p>
        </div>


        <div class="services">

            <a class="service-card"
               href="{{ route('pasien.resep.index') }}">

                <div class="service-icon">Rx</div>

                <h3>Resep Saya</h3>

                <p>
                    Lihat resep dokter, rincian obat,
                    dosis, dan status penyerahan.
                </p>

                <span class="service-action">
                    BUKA RESEP →
                </span>

            </a>


            <a class="service-card"
               href="{{ route('pasien.obat.index') }}">

                <div class="service-icon">℞</div>

                <h3>Informasi Obat</h3>

                <p>
                    Lihat daftar obat yang diresepkan,
                    dosis, frekuensi, dan aturan pemakaian.
                </p>

                <span class="service-action">
                    BUKA INFORMASI OBAT →
                </span>

            </a>


            <a class="service-card"
               href="{{ route('pasien.riwayat.index') }}">

                <div class="service-icon">▤</div>

                <h3>Riwayat Pengobatan</h3>

                <p>
                    Lihat catatan pemeriksaan, keluhan,
                    diagnosis, dan dokter pemeriksa.
                </p>

                <span class="service-action">
                    BUKA RIWAYAT →
                </span>

            </a>

        </div>

    </section>


    <!-- IDENTITAS PASIEN -->

    <section class="section" id="identitas">

        <div class="section-heading">
            <h2>Identitas Pasien</h2>

            <p>
                Informasi profil yang terdaftar pada sistem rumah sakit.
            </p>
        </div>


        <div class="identity-card">

            <div class="identity-top">

                <div>
                    <div class="identity-label">
                        NOMOR REKAM MEDIS
                    </div>

                    <div class="identity-number">
                        {{ $pasien?->nomor_rm ?? 'Belum tersedia' }}
                    </div>

                    <div class="identity-caption">
                        Identitas rekam medis pasien
                    </div>
                </div>

                <div class="identity-symbol">+</div>

            </div>


            <div class="identity-grid">

                <div class="identity-item">
                    <div class="detail-label">Nama Lengkap</div>

                    <div class="detail-value">
                        {{ $user->name }}
                    </div>
                </div>


                <div class="identity-item">
                    <div class="detail-label">Email</div>

                    <div class="detail-value">
                        {{ $user->email }}
                    </div>
                </div>


                <div class="identity-item">
                    <div class="detail-label">Nomor Telepon</div>

                    <div class="detail-value">
                        {{ $pasien?->no_telepon ?: 'Belum diisi' }}
                    </div>
                </div>


                <div class="identity-item">
                    <div class="detail-label">Tanggal Lahir</div>

                    <div class="detail-value">
                        {{ $pasien?->tanggal_lahir
                            ? \Illuminate\Support\Carbon::parse($pasien->tanggal_lahir)->format('d-m-Y')
                            : 'Belum diisi' }}
                    </div>
                </div>


                <div class="identity-item">
                    <div class="detail-label">Jenis Kelamin</div>

                    <div class="detail-value">
                        {{ $pasien?->jenis_kelamin ?: 'Belum diisi' }}
                    </div>
                </div>


                <div class="identity-item full">
                    <div class="detail-label">Alamat</div>

                    <div class="detail-value">
                        {{ $pasien?->alamat ?: 'Belum diisi' }}
                    </div>
                </div>

            </div>

        </div>


        @if (!$pasien)

            <div class="warning">
                Profil pasien belum ditemukan atau belum terhubung
                dengan akun ini. Silakan hubungi petugas administrasi.
            </div>

        @endif

    </section>


    <!-- FOOTER -->

    <footer class="footer">
        <span>© {{ date('Y') }} RS ANDALUCIA</span>

        <span>Portal Layanan Pasien</span>
    </footer>

</main>

</body>
</html>
