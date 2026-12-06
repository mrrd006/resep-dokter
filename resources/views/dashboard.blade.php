
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | RS ANDALUCIA</title>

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
            color: var(--navy);
            min-height: 100vh;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 245px;
            background: var(--navy);
            color: white;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 5px 28px;
            border-bottom: 1px solid #354158;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: var(--gold);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            font-size: 23px;
            font-weight: 700;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .4px;
        }

        .brand-subtitle {
            font-size: 9px;
            color: #AEB9C9;
            margin-top: 3px;
        }

        .nav-section {
            margin-top: 35px;
        }

        .nav-label {
            color: #8290A6;
            font-size: 9px;
            letter-spacing: 1.7px;
            font-weight: 600;
            padding: 0 10px;
            margin-bottom: 13px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 11px;
            margin-bottom: 5px;
            border-radius: 5px;
            color: #C4CDDA;
            font-size: 12px;
        }

        .nav-item.active {
            background: #263750;
            color: white;
        }

        .nav-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #718096;
        }

        .nav-item.active .nav-dot {
            background: var(--gold);
        }

        .soon {
            margin-left: auto;
            font-size: 9px;
            color: #8996A8;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #354158;
            padding-top: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #34445E;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 14px;
            font-weight: 600;
        }

        .user-name {
            font-size: 11px;
            font-weight: 600;
        }

        .user-role {
            font-size: 9px;
            color: #AEB9C9;
            margin-top: 3px;
            text-transform: uppercase;
        }

        .logout {
            width: 100%;
            padding: 11px;
            border: 1px solid #46536A;
            border-radius: 5px;
            background: transparent;
            color: #D5DCE5;
            font-family: inherit;
            font-size: 11px;
            cursor: pointer;
        }

        .logout:hover {
            background: #263750;
            color: white;
        }

        /* MAIN CONTENT */

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .breadcrumb {
            font-size: 11px;
            color: var(--muted);
        }

        .breadcrumb strong {
            color: var(--navy);
            font-weight: 600;
        }

        .system-status {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
            color: #64748B;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #4C9B73;
        }

        .content {
            max-width: 1250px;
            margin: auto;
            padding: 45px 40px;
        }

        .eyebrow {
            font-size: 10px;
            color: var(--muted);
            letter-spacing: 1.8px;
            margin-bottom: 12px;
        }

        .page-title {
            font-size: 30px;
            font-weight: 600;
            letter-spacing: -1px;
        }

        .welcome-text {
            color: var(--muted);
            font-size: 12px;
            margin-top: 9px;
        }

        /* WELCOME PANEL */

        .welcome-panel {
            margin-top: 35px;
            background: var(--navy);
            color: white;
            padding: 30px;
            border-radius: 7px;
        }

        .welcome-panel .small-label {
            color: var(--gold);
            font-size: 9px;
            letter-spacing: 1.7px;
        }

        .welcome-panel h2 {
            font-size: 23px;
            font-weight: 600;
            margin-top: 12px;
        }

        .welcome-panel p {
            font-size: 11px;
            color: #C3CDDA;
            margin-top: 9px;
            line-height: 1.7;
        }

        /* MODULES */

        .section-heading {
            margin-top: 38px;
            margin-bottom: 17px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-heading h3 {
            font-size: 14px;
            font-weight: 600;
        }

        .section-heading span {
            font-size: 10px;
            color: var(--muted);
        }

        .module-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .module-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 23px 20px;
            min-height: 175px;
        }

        .module-number {
            font-size: 10px;
            color: var(--gold);
            font-weight: 700;
            letter-spacing: 1px;
        }

        .module-card h4 {
            font-size: 13px;
            margin-top: 20px;
            font-weight: 600;
        }

        .module-card p {
            font-size: 11px;
            line-height: 1.7;
            color: var(--muted);
            margin-top: 9px;
        }

        .module-status {
            display: inline-block;
            margin-top: 15px;
            font-size: 9px;
            color: #8A929D;
            letter-spacing: .5px;
        }

        /* INFORMATION */

        .info-panel {
            background: white;
            border: 1px solid var(--border);
            padding: 20px;
            border-radius: 6px;
            margin-top: 22px;
            display: flex;
            gap: 13px;
            align-items: flex-start;
        }

        .info-mark {
            width: 23px;
            height: 23px;
            background: #F5EACB;
            color: #8A6922;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 12px;
            flex-shrink: 0;
        }

        .info-panel h4 {
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-panel p {
            font-size: 10px;
            color: var(--muted);
            line-height: 1.7;
        }

        .footer {
            margin-top: 45px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            font-size: 9px;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .sidebar {
                width: 205px;
            }

            .content {
                padding: 30px 25px;
            }

            .topbar {
                padding: 0 25px;
            }

            .module-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            .app {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .nav-section {
                margin-top: 15px;
            }

            .nav-item {
                display: inline-flex;
                margin-right: 4px;
                padding: 9px;
            }

            .nav-label {
                margin-bottom: 8px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .user-info {
                margin-bottom: 10px;
            }

            .content {
                padding: 28px 18px;
            }

            .topbar {
                height: 55px;
                padding: 0 18px;
            }

            .module-grid {
                grid-template-columns: 1fr;
            }

            .welcome-panel {
                padding: 24px;
            }

            .page-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

@php
    $roleName = [
        'dokter' => 'Dokter',
        'farmasi' => 'Farmasi',
        'pasien' => 'Pasien'
    ][$user->role] ?? 'Pengguna';

    $menuItems = match ($user->role) {
        'dokter' => [
            'Overview',
            'Data Pasien',
            'Buat Resep',
            'Riwayat Resep'
        ],
        'farmasi' => [
            'Overview',
            'Data Obat',
            'Stok Obat',
            'Resep Masuk',
            'Penyerahan Obat'
        ],
        'pasien' => [
            'Overview',
            'Resep Saya',
            'Informasi Obat',
            'Riwayat Pengobatan'
        ],
        default => ['Overview']
    };

    $modules = match ($user->role) {
        'dokter' => [
            [
                'title' => 'Data Pasien',
                'description' => 'Melihat dan mengelola informasi pasien yang terdaftar.'
            ],
            [
                'title' => 'Pembuatan Resep',
                'description' => 'Membuat resep obat berdasarkan pemeriksaan pasien.'
            ],
            [
                'title' => 'Riwayat Resep',
                'description' => 'Melihat daftar resep yang pernah diterbitkan.'
            ]
        ],
        'farmasi' => [
            [
                'title' => 'Data Obat',
                'description' => 'Mengelola informasi obat yang tersedia di farmasi.'
            ],
            [
                'title' => 'Manajemen Stok',
                'description' => 'Memantau persediaan dan perubahan stok obat.'
            ],
            [
                'title' => 'Resep Masuk',
                'description' => 'Memeriksa resep yang dikirimkan oleh dokter.'
            ]
        ],
        'pasien' => [
            [
                'title' => 'Resep Saya',
                'description' => 'Melihat resep yang diterbitkan untuk akun pasien.'
            ],
            [
                'title' => 'Informasi Obat',
                'description' => 'Melihat rincian dan aturan penggunaan obat.'
            ],
            [
                'title' => 'Riwayat Pengobatan',
                'description' => 'Melihat riwayat resep dan pelayanan pengobatan.'
            ]
        ],
        default => []
    };
@endphp

<div class="app">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">+</div>

            <div>
                <div class="brand-name">RS ANDALUCIA</div>
                <div class="brand-subtitle">
                    MEDICAL INFORMATION SYSTEM
                </div>
            </div>

        </div>

        <div class="nav-section">

            <div class="nav-label">WORKSPACE</div>

            @foreach ($menuItems as $index => $item)

                <div class="nav-item {{ $index === 0 ? 'active' : '' }}">

                    <span class="nav-dot"></span>

                    <span>{{ $item }}</span>

                    @if ($index !== 0)
                        <span class="soon">SOON</span>
                    @endif

                </div>

            @endforeach

        </div>

        <div class="sidebar-bottom">

            <div class="user-info">

                <div class="avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <div class="user-name">
                        {{ $user->name }}
                    </div>

                    <div class="user-role">
                        {{ $roleName }}
                    </div>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout">
                    Keluar dari Sistem
                </button>
            </form>

        </div>

    </aside>


    <!-- MAIN AREA -->

    <main class="main">

        <header class="topbar">

            <div class="breadcrumb">
                RS ANDALUCIA / <strong>{{ strtoupper($user->role) }}</strong>
            </div>

            <div class="system-status">
                <span class="status-dot"></span>
                Local System
            </div>

        </header>


        <div class="content">

            <div class="eyebrow">
                {{ strtoupper($roleName) }} WORKSPACE
            </div>

            <h1 class="page-title">
                Dashboard
            </h1>

            <p class="welcome-text">
                Selamat datang kembali, {{ $user->name }}.
            </p>


            <!-- WELCOME PANEL -->

            <section class="welcome-panel">

                <div class="small-label">
                    RS ANDALUCIA MEDICAL SYSTEM
                </div>

                @if ($user->role === 'dokter')

                    <h2>Doctor Workspace</h2>

                    <p>
                        Kelola pelayanan pasien dan proses pembuatan
                        resep obat melalui sistem terintegrasi.
                    </p>

                @elseif ($user->role === 'farmasi')

                    <h2>Pharmacy Workspace</h2>

                    <p>
                        Kelola persediaan obat dan proses pelayanan
                        resep dari dokter secara terintegrasi.
                    </p>

                @elseif ($user->role === 'pasien')

                    <h2>Patient Workspace</h2>

                    <p>
                        Akses informasi resep dan pantau riwayat
                        pengobatan melalui akun pribadi Anda.
                    </p>

                @endif

            </section>


            <!-- MODULE SECTION -->

            <div class="section-heading">

                <h3>Modul Sistem</h3>

                <span>{{ count($modules) }} modul tersedia dalam rancangan</span>

            </div>


            <div class="module-grid">

                @foreach ($modules as $index => $module)

                    <article class="module-card">

                        <div class="module-number">
                            0{{ $index + 1 }}
                        </div>

                        <h4>
                            {{ $module['title'] }}
                        </h4>

                        <p>
                            {{ $module['description'] }}
                        </p>

                        <span class="module-status">
                            DALAM PENGEMBANGAN
                        </span>

                    </article>

                @endforeach

            </div>


            <!-- INFORMATION -->

            <div class="info-panel">

                <div class="info-mark">i</div>

                <div>
                    <h4>Informasi Sistem</h4>

                    <p>
                        Modul aplikasi akan diaktifkan secara bertahap.
                        Data dan aktivitas akan ditampilkan setelah
                        fitur terkait terhubung dengan database.
                    </p>
                </div>

            </div>


            <footer class="footer">

                <span>© 2026 RS ANDALUCIA</span>

                <span>Medical Information System</span>

            </footer>

        </div>

    </main>

</div>

</body>
</html>
