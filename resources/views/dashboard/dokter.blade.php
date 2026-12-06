<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#173B63">
    <title>Dashboard Dokter | RS ANDALUCIA</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

        :root {
            --navy: #173B63;
            --navy-dark: #142E4B;
            --gold: #D6AD42;
            --ink: #203247;
            --muted: #718096;
            --line: #E4EAF0;
            --surface: #F6F8FB;
            --white: #FFFFFF;
            --blue-soft: #EAF2F9;
            --green: #27845B;
            --green-soft: #EAF6EF;
            --shadow: 0 10px 28px rgba(23, 59, 99, .055);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            color: var(--ink);
            background: var(--surface);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }

        .topbar-inner {
            width: min(1180px, calc(100% - 48px));
            min-height: 74px;
            margin: 0 auto;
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

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            color: var(--navy-dark);
            background: var(--gold);
            border-radius: 11px;
            font-size: 27px;
            font-weight: 700;
        }

        .brand-name {
            color: var(--navy-dark);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .4px;
        }

        .brand-subtitle {
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
            letter-spacing: .9px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .system-status {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 10px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #49A879;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 18px;
            border-left: 1px solid var(--line);
        }

        .avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            color: var(--navy);
            background: var(--blue-soft);
            border-radius: 50%;
            font-size: 13px;
            font-weight: 700;
        }

        .user-name {
            max-width: 170px;
            overflow: hidden;
            color: var(--ink);
            font-size: 10px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-role {
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
        }

        .logout-button {
            padding: 9px 12px;
            color: var(--navy);
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: var(--blue-soft);
        }

        .container {
            width: min(1180px, calc(100% - 48px));
            margin: 0 auto;
            padding: 36px 0 28px;
        }

        .breadcrumb {
            margin-bottom: 22px;
            color: #8793A2;
            font-size: 10px;
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        .page-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 23px;
        }

        .eyebrow {
            color: #9B7A2B;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.8px;
        }

        .page-heading h1 {
            margin-top: 8px;
            color: var(--navy-dark);
            font-size: clamp(27px, 4vw, 34px);
            font-weight: 700;
            letter-spacing: -1px;
        }

        .page-heading p {
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .date-label {
            padding: 9px 12px;
            color: var(--navy);
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 7px;
            font-size: 10px;
            white-space: nowrap;
        }

        .welcome {
            position: relative;
            overflow: hidden;
            padding: 29px 32px;
            color: var(--white);
            background:
                radial-gradient(circle at 88% 15%, rgba(214, 173, 66, .17), transparent 23%),
                linear-gradient(110deg, var(--navy-dark), var(--navy));
            border-radius: 14px;
            box-shadow: var(--shadow);
        }

        .welcome::after {
            content: "";
            position: absolute;
            top: -155px;
            right: 7%;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 50%;
            box-shadow: 0 0 0 22px rgba(255,255,255,.025),
                        0 0 0 46px rgba(255,255,255,.02);
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 650px;
        }

        .welcome .eyebrow {
            color: #E8C96F;
        }

        .welcome h2 {
            margin-top: 11px;
            font-size: 23px;
            font-weight: 600;
            letter-spacing: -.5px;
        }

        .welcome p {
            margin-top: 8px;
            color: #D3DFEA;
            font-size: 11px;
            line-height: 1.8;
        }

        .section {
            margin-top: 29px;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            color: var(--navy-dark);
            font-size: 15px;
            font-weight: 700;
        }

        .section-heading p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .stat-card {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            min-height: 116px;
            padding: 19px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 11px;
            box-shadow: 0 5px 18px rgba(23, 59, 99, .03);
        }

        .stat-label {
            color: var(--muted);
            font-size: 10px;
        }

        .stat-value {
            margin-top: 10px;
            color: var(--navy-dark);
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.7px;
        }

        .stat-note {
            margin-top: 5px;
            color: #8793A2;
            font-size: 9px;
        }

        .stat-icon {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            flex: 0 0 37px;
            color: var(--navy);
            background: var(--blue-soft);
            border-radius: 9px;
            font-size: 17px;
            font-weight: 700;
        }

        .stat-card:nth-child(2) .stat-icon {
            color: var(--green);
            background: var(--green-soft);
        }

        .stat-card:nth-child(3) .stat-icon {
            color: #98752A;
            background: #F8F1DF;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(260px, .8fr);
            gap: 15px;
        }

        .panel {
            min-width: 0;
            padding: 21px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 11px;
            box-shadow: 0 5px 18px rgba(23, 59, 99, .03);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .panel-heading h3 {
            color: var(--navy-dark);
            font-size: 12px;
            font-weight: 700;
        }

        .panel-heading span {
            color: var(--muted);
            font-size: 9px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 11px 9px;
            color: #8491A0;
            background: #F7F9FB;
            border-bottom: 1px solid var(--line);
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 13px 9px;
            color: #526174;
            border-bottom: 1px solid #EEF1F4;
            font-size: 10px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .patient-name {
            color: var(--navy-dark);
            font-weight: 700;
        }

        .patient-rm {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
        }

        .empty-state {
            padding: 28px 12px;
            color: var(--muted);
            text-align: center;
            font-size: 10px;
            line-height: 1.8;
        }

        .quick-card {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid var(--line);
        }

        .quick-card:first-of-type {
            padding-top: 3px;
        }

        .quick-card:last-of-type {
            border-bottom: 0;
        }

        .quick-icon {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            flex: 0 0 37px;
            color: var(--navy);
            background: var(--blue-soft);
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
        }

        .quick-card h4 {
            color: var(--navy-dark);
            font-size: 11px;
        }

        .quick-card p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.6;
        }

        .primary-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            margin-top: 16px;
            padding: 12px 14px;
            color: var(--white);
            background: var(--navy);
            border: 1px solid var(--navy);
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            transition: .2s;
        }

        .primary-link:hover {
            background: #244D77;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 32px;
            padding-top: 16px;
            color: #8793A2;
            border-top: 1px solid var(--line);
            font-size: 9px;
        }

        @media (max-width: 850px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .topbar-inner,
            .container {
                width: calc(100% - 32px);
            }

            .topbar-inner {
                min-height: 66px;
            }

            .system-status,
            .user-meta {
                display: none;
            }

            .user-info {
                padding-left: 0;
                border-left: 0;
            }

            .topbar-right {
                gap: 10px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome {
                padding: 25px 22px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                min-height: 100px;
            }

            .footer {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ route('dokter.dashboard') }}" class="brand">
            <div class="brand-mark" aria-hidden="true">+</div>
            <div>
                <div class="brand-name">RS ANDALUCIA</div>
                <div class="brand-subtitle">MEDICAL INFORMATION SYSTEM</div>
            </div>
        </a>

        <div class="topbar-right">
            <div class="system-status">
                <span class="status-dot"></span>
                Sistem Aktif
            </div>

            <div class="user-info">
                <div class="avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="user-meta">
                    <div class="user-name">{{ $user->name }}</div>
                    <div class="user-role">Dokter</div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="container">

    <div class="breadcrumb">
        RS ANDALUCIA <span aria-hidden="true">/</span>
        <strong>DASHBOARD DOKTER</strong>
    </div>

    <section class="page-heading">
        <div>
            <div class="eyebrow">DOKTER WORKSPACE</div>
            <h1>Dashboard Dokter</h1>
            <p>Selamat bertugas, {{ $user->name }}. Pantau aktivitas pelayanan pasien Anda.</p>
        </div>

        <div class="date-label">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </section>

    <section class="welcome">
        <div class="welcome-content">
            <div class="eyebrow">RS ANDALUCIA MEDICAL SYSTEM</div>
            <h2>Doctor Workspace</h2>
            <p>
                Kelola data pasien, lakukan pemeriksaan, catat diagnosis,
                dan terbitkan resep melalui satu sistem pelayanan kesehatan.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <h2>Ringkasan Aktivitas</h2>
                <p>Informasi jumlah pasien dan aktivitas pemeriksaan.</p>
            </div>
        </div>

        <div class="stats-grid">
            <article class="stat-card">
                <div>
                    <div class="stat-label">Total Pasien Terdaftar</div>
                    <div class="stat-value">{{ number_format($totalPasien) }}</div>
                    <div class="stat-note">Seluruh pasien dalam sistem</div>
                </div>
                <div class="stat-icon" aria-hidden="true">♙</div>
            </article>

            <article class="stat-card">
                <div>
                    <div class="stat-label">Total Pemeriksaan Saya</div>
                    <div class="stat-value">{{ number_format($totalPemeriksaan) }}</div>
                    <div class="stat-note">Pemeriksaan oleh akun dokter ini</div>
                </div>
                <div class="stat-icon" aria-hidden="true">＋</div>
            </article>

            <article class="stat-card">
                <div>
                    <div class="stat-label">Pemeriksaan Hari Ini</div>
                    <div class="stat-value">{{ number_format($pemeriksaanHariIni) }}</div>
                    <div class="stat-note">Aktivitas pada hari ini</div>
                </div>
                <div class="stat-icon" aria-hidden="true">▣</div>
            </article>
        </div>
    </section>

    <section class="section content-grid">

        <div class="panel">
            <div class="panel-heading">
                <h3>Pemeriksaan Terbaru</h3>
                <span>5 aktivitas terakhir</span>
            </div>

            @if ($pemeriksaanTerbaru->isNotEmpty())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>PASIEN</th>
                                <th>TANGGAL</th>
                                <th>DIAGNOSIS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pemeriksaanTerbaru as $pemeriksaan)
                                <tr>
                                    <td>
                                        <span class="patient-name">
                                            {{ $pemeriksaan->pasien?->user?->name ?? 'Pasien tidak tersedia' }}
                                        </span>
                                        <span class="patient-rm">
                                            {{ $pemeriksaan->pasien?->nomor_rm ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $pemeriksaan->tanggal_pemeriksaan
                                            ? $pemeriksaan->tanggal_pemeriksaan->format('d-m-Y')
                                            : '-' }}
                                    </td>
                                    <td>
                                        {{ \Illuminate\Support\Str::limit($pemeriksaan->diagnosis, 42) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <strong>Belum ada pemeriksaan.</strong><br>
                    Aktivitas pemeriksaan pasien akan ditampilkan di sini.
                </div>
            @endif
        </div>

        <aside class="panel">
            <div class="panel-heading">
                <h3>Akses Cepat</h3>
                <span>Menu dokter</span>
            </div>

            <div class="quick-card">
                <div class="quick-icon" aria-hidden="true">♙</div>
                <div>
                    <h4>Data Pasien</h4>
                    <p>Cari pasien berdasarkan nama atau nomor rekam medis.</p>
                </div>
            </div>

            <div class="quick-card">
                <div class="quick-icon" aria-hidden="true">＋</div>
                <div>
                    <h4>Pemeriksaan Pasien</h4>
                    <p>Buka data pasien untuk memulai proses pemeriksaan.</p>
                </div>
            </div>

            <a href="{{ route('dokter.pasien.index') }}" class="primary-link">
                Buka Daftar Pasien <span aria-hidden="true">→</span>
            </a>
        </aside>

    </section>

    <footer class="footer">
        <span>© {{ date('Y') }} RS ANDALUCIA</span>
        <span>Doctor Workspace · Medical Information System</span>
    </footer>

</main>

</body>
</html>
