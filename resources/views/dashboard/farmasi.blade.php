
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Farmasi | RS ANDALUCIA</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --navy: #101D35;
            --navy-light: #1D2D49;
            --gold: #D6AD42;
            --ivory: #F6F3EC;
            --white: #FFFFFF;
            --text: #202C3D;
            --muted: #8490A0;
            --border: #E8E9EC;
            --green: #32835C;
            --orange: #B7832F;
            --red: #B64A3A;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', 'Segoe UI', Arial, sans-serif;
            background: var(--ivory);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        /* =================================
           APP LAYOUT
        ================================= */

        .app {
            display: grid;
            grid-template-columns: 255px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* =================================
           SIDEBAR
        ================================= */

        .sidebar {
            background: var(--navy);
            color: white;
            padding: 27px 19px 20px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 5px 25px;
            border-bottom: 1px solid #344158;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            background: var(--gold);
            color: var(--navy);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .brand-subtitle {
            font-size: 8px;
            letter-spacing: 1px;
            color: #AEB9C9;
            margin-top: 4px;
        }

        .nav-section {
            margin-top: 31px;
        }

        .nav-label {
            color: #8290A6;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 10px;
            margin-bottom: 12px;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 11px;
            border-radius: 6px;
            color: #C2CCDA;
            font-size: 12px;
            transition: .2s;
        }

        .nav-item:hover {
            background: var(--navy-light);
            color: white;
        }

        .nav-item.active {
            background: #263750;
            color: white;
            border-left: 3px solid var(--gold);
            padding-left: 8px;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nav-icon svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nav-tag {
            margin-left: auto;
            font-size: 8px;
            color: #A3AEC0;
            letter-spacing: .5px;
        }

        .nav-disabled {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 11px;
            color: #8290A6;
            font-size: 12px;
            opacity: .6;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #344158;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 17px;
        }

        .avatar {
            width: 37px;
            height: 37px;
            background: #34445E;
            color: var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 11px;
            font-weight: 600;
        }

        .user-role {
            font-size: 9px;
            color: #AEB9C9;
            margin-top: 4px;
        }

        .logout {
            width: 100%;
            padding: 11px;
            background: transparent;
            border: 1px solid #46536A;
            border-radius: 6px;
            color: #D5DCE5;
            font-size: 11px;
            cursor: pointer;
            transition: .2s;
        }

        .logout:hover {
            background: #263750;
            color: white;
        }

        /* =================================
           MAIN CONTENT
        ================================= */

        .main {
            min-width: 0;
        }

        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
        }

        .breadcrumb {
            font-size: 11px;
            color: var(--muted);
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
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

        .date-label {
            font-size: 10px;
            color: var(--muted);
        }

        .content {
            max-width: 1300px;
            margin: auto;
            padding: 35px 38px;
        }

        /* =================================
           PAGE HEADING
        ================================= */

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
        }

        .eyebrow {
            color: var(--muted);
            font-size: 9px;
            letter-spacing: 1.8px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .page-title {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.7px;
            color: var(--navy);
        }

        .welcome-text {
            color: var(--muted);
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .date-box {
            background: white;
            border: 1px solid var(--border);
            padding: 10px 14px;
            border-radius: 6px;
            color: #526176;
            font-size: 10px;
            white-space: nowrap;
        }

        /* =================================
           WELCOME PANEL
        ================================= */

        .welcome-panel {
            margin-top: 27px;
            padding: 29px 31px;
            background: var(--navy);
            color: white;
            border-radius: 9px;
            position: relative;
            overflow: hidden;
        }

        .welcome-panel::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            right: 35px;
            top: -105px;
            border: 1px solid rgba(214,173,66,.2);
            border-radius: 50%;
        }

        .welcome-panel::before {
            content: "";
            position: absolute;
            width: 160px;
            height: 160px;
            right: 65px;
            top: -75px;
            border: 1px solid rgba(214,173,66,.16);
            border-radius: 50%;
        }

        .welcome-label {
            font-size: 9px;
            color: var(--gold);
            letter-spacing: 1.7px;
            font-weight: 600;
        }

        .welcome-panel h2 {
            font-size: 21px;
            font-weight: 600;
            margin-top: 12px;
            position: relative;
            z-index: 1;
        }

        .welcome-panel p {
            max-width: 650px;
            font-size: 11px;
            line-height: 1.8;
            color: #C4CEDB;
            margin-top: 9px;
            position: relative;
            z-index: 1;
        }

        /* =================================
           STATISTICS
        ================================= */

        .section-heading {
            margin-top: 33px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .section-heading h3 {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
        }

        .section-heading span {
            font-size: 10px;
            color: var(--muted);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 18px;
            min-width: 0;
            transition: .2s;
        }

        .stat-card:hover {
            border-color: #C9D0D9;
            transform: translateY(-2px);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .stat-icon {
            width: 31px;
            height: 31px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            background: #F1F3F6;
            color: #45546A;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .stat-value {
            font-size: 27px;
            font-weight: 700;
            margin-top: 13px;
            color: var(--navy);
            letter-spacing: -.5px;
        }

        .stat-note {
            font-size: 9px;
            color: var(--muted);
            margin-top: 5px;
            line-height: 1.5;
        }

        .stat-warning .stat-icon {
            background: #FFF5E4;
            color: var(--orange);
        }

        .stat-warning .stat-value {
            color: var(--orange);
        }

        .stat-danger .stat-icon {
            background: #FCEDEC;
            color: var(--red);
        }

        .stat-danger .stat-value {
            color: var(--red);
        }

        .stat-success .stat-icon {
            background: #E8F5ED;
            color: var(--green);
        }

        .stat-success .stat-value {
            color: var(--green);
        }

        /* =================================
           CONTENT GRID
        ================================= */

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(240px, .85fr);
            gap: 17px;
            margin-top: 32px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 21px;
            min-width: 0;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .panel-heading h3 {
            font-size: 13px;
            font-weight: 700;
        }

        .panel-heading span {
            font-size: 9px;
            color: var(--muted);
        }

        /* =================================
           ANALYTICS / CHARTS
        ================================= */

        .analytics-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
            gap: 17px;
            margin-top: 24px;
        }

        .chart-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 21px;
            min-width: 0;
        }

        .chart-panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .chart-panel-header h3 {
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
        }

        .chart-panel-header p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.6;
        }

        .chart-period {
            flex-shrink: 0;
            padding: 6px 9px;
            border-radius: 5px;
            background: #F5F6F8;
            color: #667386;
            font-size: 9px;
            font-weight: 600;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 275px;
        }

        .chart-note {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #EEF0F3;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.6;
        }

        .chart-empty {
            display: none;
            min-height: 220px;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
        }

        /* =================================
           MODULES
        ================================= */

        .module-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .module-card {
            display: block;
            padding: 16px;
            background: #FCFCFD;
            border: 1px solid var(--border);
            border-radius: 7px;
            transition: .2s;
        }

        a.module-card:hover {
            border-color: #B7C1CF;
            background: white;
            transform: translateY(-2px);
        }

        .module-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .module-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EDF1F6;
            color: var(--navy);
            border-radius: 7px;
        }

        .module-icon svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .module-arrow {
            color: #9BA5B2;
            font-size: 17px;
        }

        .module-card h4 {
            font-size: 11px;
            margin-top: 15px;
            font-weight: 700;
        }

        .module-card p {
            font-size: 9px;
            line-height: 1.7;
            color: var(--muted);
            margin-top: 6px;
            min-height: 31px;
        }

        .module-link {
            font-size: 9px;
            color: #31577F;
            font-weight: 700;
            display: inline-block;
            margin-top: 12px;
        }
        /* =================================
           ALERT PANEL
        ================================= */

        .alert-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 0;
            border-bottom: 1px solid #EEF0F3;
        }

        .alert-item:first-of-type {
            padding-top: 2px;
        }

        .alert-item:last-of-type {
            border-bottom: none;
        }

        .alert-icon {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .alert-icon.warning {
            color: var(--orange);
            background: #FFF5E4;
        }

        .alert-icon.danger {
            color: var(--red);
            background: #FCEDEC;
        }

        .alert-icon svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .alert-text {
            flex: 1;
        }

        .alert-text h4 {
            font-size: 10px;
            font-weight: 700;
        }

        .alert-text p {
            color: var(--muted);
            font-size: 9px;
            margin-top: 5px;
            line-height: 1.5;
        }

        .alert-count {
            font-size: 17px;
            font-weight: 700;
            color: var(--navy);
        }
        /* =================================
           DEVELOPMENT
        ================================= */

        .development-panel {
            margin-top: 19px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
        }

        .development-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .development-item {
            padding: 13px;
            background: #FAFAFB;
            border: 1px solid #EEF0F3;
            border-radius: 6px;
        }

        .development-item h4 {
            font-size: 10px;
            font-weight: 600;
        }

        .development-item p {
            font-size: 9px;
            color: var(--muted);
            margin-top: 5px;
        }

        .development-status {
            display: inline-block;
            font-size: 8px;
            color: #7B8796;
            margin-top: 9px;
            font-weight: 600;
            letter-spacing: .5px;
        }

        /* =================================
           FOOTER
        ================================= */

        .footer {
            margin-top: 32px;
            padding-top: 17px;
            border-top: 1px solid #E1E2E3;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--muted);
            font-size: 9px;
        }

        /* =================================
           RESPONSIVE
        ================================= */

        @media(max-width: 1150px) {
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-grid,
            .analytics-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 850px) {
            .app {
                grid-template-columns: 215px minmax(0, 1fr);
            }

            .content {
                padding: 27px 22px;
            }

            .topbar {
                padding: 0 22px;
            }
        }

        @media(max-width: 680px) {
            .app {
                display: block;
            }

            .sidebar {
                position: relative;
                height: auto;
                min-height: 0;
                padding: 18px;
            }

            .brand {
                padding-bottom: 17px;
            }

            .nav-section {
                margin-top: 20px;
            }

            .nav-list {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sidebar-bottom {
                margin-top: 17px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
            }

            .user-info {
                margin-bottom: 0;
            }

            .sidebar-bottom form {
                width: 45%;
            }

            .topbar {
                height: 55px;
                padding: 0 17px;
            }

            .content {
                padding: 25px 17px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .date-box {
                display: none;
            }

            .welcome-panel {
                padding: 23px;
            }

            .module-list {
                grid-template-columns: 1fr;
            }

            .chart-container {
                height: 250px;
            }

            .development-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 420px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 23px;
            }

            .topbar-right {
                gap: 5px;
            }

            .system-status {
                font-size: 9px;
            }

            .footer {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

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

            <div class="nav-label">
                PHARMACY WORKSPACE
            </div>

            <nav class="nav-list">

                <a href="{{ route('dashboard') }}"
                   class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>
                    </span>

                    Dashboard
                </a>


                <a href="{{ route('farmasi.obat.index') }}"
                   class="nav-item {{ request()->routeIs('farmasi.obat.*') ? 'active' : '' }}">

                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="m10 4 10 10a4 4 0 0 1-6 6L4 10a4 4 0 0 1 6-6Z"/>
                            <path d="m8 8 8 8"/>
                        </svg>
                    </span>

                    Manajemen Obat
                </a>


                <a href="{{ route('farmasi.stok.masuk') }}"
                   class="nav-item {{ request()->routeIs('farmasi.stok.masuk*') ? 'active' : '' }}">

                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 5v14"/>
                            <path d="m5 12 7-7 7 7"/>
                            <path d="M4 20h16"/>
                        </svg>
                    </span>

                    Stok Masuk
                </a>


                <a href="{{ route('farmasi.stok.batch') }}"
                   class="nav-item {{ request()->routeIs('farmasi.stok.batch') ? 'active' : '' }}">

                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 5h16v14H4z"/>
                            <path d="M4 10h16"/>
                            <path d="M9 5v14"/>
                        </svg>
                    </span>

                    Monitoring Batch
                </a>


                <a href="{{ route('farmasi.stok.keluar') }}"
                   class="nav-item {{ request()->routeIs('farmasi.stok.keluar*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 5v14"/>
                            <path d="m19 12-7 7-7-7"/>
                            <path d="M4 20h16"/>
                        </svg>
                    </span>
                    Stok Keluar
                </a>


                <a href="{{ route('farmasi.stok.mutasi') }}"
                   class="nav-item {{ request()->routeIs('farmasi.stok.mutasi') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 12a9 9 0 1 0 3-6.7"/>
                            <path d="M3 4v5h5"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </span>
                    Riwayat Mutasi
                </a>


                <a href="{{ route('farmasi.resep.index') }}"
                   class="nav-item {{ request()->routeIs('farmasi.resep.*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M7 3h10l4 4v14H3V3z"/>
                            <path d="M7 3v5h10V3"/>
                            <path d="M7 14h10M7 18h7"/>
                        </svg>
                    </span>
                    Resep Masuk
                </a>

            </nav>

        </div>


        <!-- USER PROFILE -->

        <div class="sidebar-bottom">

            <div class="user-info">

                <div class="avatar">
                    {{ strtoupper(substr($user->name ?? 'F', 0, 1)) }}
                </div>

                <div>
                    <div class="user-name">
                        {{ $user->name ?? 'Petugas Farmasi' }}
                    </div>

                    <div class="user-role">
                        PETUGAS FARMASI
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


    <!-- MAIN -->

    <main class="main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="breadcrumb">
                RS ANDALUCIA / <strong>FARMASI</strong>
            </div>

            <div class="topbar-right">

                <div class="system-status">
                    <span class="status-dot"></span>
                    Sistem Aktif
                </div>

                <div class="date-label">
                    {{ now()->locale('id')->translatedFormat('d F Y') }}
                </div>

            </div>

        </header>


        <!-- CONTENT -->

        <div class="content">


            <!-- PAGE HEADING -->

            <section class="page-heading">

                <div>

                    <div class="eyebrow">
                        PHARMACY MANAGEMENT
                    </div>

                    <h1 class="page-title">
                        Dashboard Farmasi
                    </h1>

                    <p class="welcome-text">
                        Selamat datang, {{ $user->name }}.
                        Berikut ringkasan pengelolaan persediaan obat.
                    </p>

                </div>

                <div class="date-box">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>

            </section>


            <!-- WELCOME PANEL -->

            <section class="welcome-panel">

                <div class="welcome-label">
                    RS ANDALUCIA MEDICAL SYSTEM
                </div>

                <h2>
                    Pharmacy Management Workspace
                </h2>

                <p>
                    Kelola data obat, penerimaan persediaan,
                    monitoring batch, dan tanggal kedaluwarsa
                    melalui satu sistem informasi farmasi.
                </p>

            </section>


            <!-- STATISTICS -->

            <div class="section-heading">

                <h3>Ringkasan Persediaan</h3>

                <span>Informasi berdasarkan database MySQL</span>

            </div>


            <section class="stat-grid">


                <!-- TOTAL OBAT -->

                <div class="stat-card">

                    <div class="stat-top">

                        <div class="stat-label">
                            Total Jenis Obat Aktif
                        </div>

                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="m10 4 10 10a4 4 0 0 1-6 6L4 10a4 4 0 0 1 6-6Z"/>
                                <path d="m8 8 8 8"/>
                            </svg>
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ number_format($totalJenisObat ?? 0) }}
                    </div>

                    <div class="stat-note">
                        Jenis obat terdaftar dan aktif
                    </div>

                </div>


                <!-- TOTAL STOK -->

                <div class="stat-card stat-success">

                    <div class="stat-top">

                        <div class="stat-label">
                            Batch Layak Pakai
                        </div>

                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="m3 7 9-4 9 4-9 4-9-4Z"/>
                                <path d="m3 7 9 4 9-4"/>
                                <path d="M3 7v10l9 4 9-4V7"/>
                                <path d="M12 11v10"/>
                            </svg>
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ number_format($totalBatchLayak ?? 0) }}
                    </div>

                    <div class="stat-note">
                        Batch aktif dengan stok tersedia dan belum kedaluwarsa
                    </div>

                </div>


                <!-- EXPIRED SOON -->

                <div class="stat-card stat-warning">

                    <div class="stat-top">

                        <div class="stat-label">
                            Segera Kedaluwarsa
                        </div>

                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ number_format($batchSegera ?? 0) }}
                    </div>

                    <div class="stat-note">
                        Batch dalam 30 hari ke depan
                    </div>

                </div>


                <!-- EXPIRED -->

                <div class="stat-card stat-danger">

                    <div class="stat-top">

                        <div class="stat-label">
                            Batch Kedaluwarsa
                        </div>

                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v5"/>
                                <path d="M12 16h.01"/>
                            </svg>
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ number_format($batchKedaluwarsa ?? 0) }}
                    </div>

                    <div class="stat-note">
                        Batch yang masih memiliki stok
                    </div>

                </div>


            </section>




            <!-- ANALITIK PERSEDIAAN -->

            <div class="section-heading">
                <h3>Analitik Persediaan</h3>
                <span>Visualisasi berdasarkan data database</span>
            </div>

            <section class="analytics-grid">

                <!-- PIE CHART: DISTRIBUSI KATEGORI OBAT -->
                <div class="chart-panel">
                    <div class="chart-panel-header">
                        <div>
                            <h3>Distribusi Jenis Obat</h3>
                            <p>Perbandingan jumlah obat aktif berdasarkan kategori.</p>
                        </div>
                        <span class="chart-period">Kategori</span>
                    </div>

                    <div class="chart-container" id="kategoriChartContainer">
                        <canvas id="kategoriObatChart" aria-label="Diagram distribusi jenis obat berdasarkan kategori" role="img"></canvas>
                    </div>
                    <div class="chart-empty" id="kategoriChartEmpty">
                        Belum ada data kategori obat untuk ditampilkan.
                    </div>
                    <div class="chart-note">
                        Grafik dihitung berdasarkan jumlah jenis obat aktif, bukan jumlah unit stok.
                    </div>
                </div>

                <!-- BAR CHART: STATUS BATCH -->
                <div class="chart-panel">
                    <div class="chart-panel-header">
                        <div>
                            <h3>Komposisi Status Batch</h3>
                            <p>Jumlah batch menurut kondisi persediaannya.</p>
                        </div>
                        <span class="chart-period">Saat ini</span>
                    </div>

                    <div class="chart-container" id="statusBatchChartContainer">
                        <canvas id="statusBatchChart" aria-label="Grafik jumlah batch berdasarkan status" role="img"></canvas>
                    </div>
                    <div class="chart-empty" id="statusBatchChartEmpty">
                        Belum ada data batch untuk ditampilkan.
                    </div>
                    <div class="chart-note">
                        Batch segera kedaluwarsa dihitung untuk 30 hari ke depan. Batch kedaluwarsa hanya dihitung jika stoknya masih tersedia.
                    </div>
                </div>

            </section>


            <!-- DASHBOARD GRID -->

            <section class="dashboard-grid">


                <!-- QUICK ACCESS -->

                <div class="panel">

                    <div class="panel-heading">

                        <h3>Akses Modul Farmasi</h3>

                        <span>Menu utama</span>

                    </div>


                    <div class="module-list">


                        <!-- MANAGEMEN OBAT -->

                        <a href="{{ route('farmasi.obat.index') }}"
                           class="module-card">

                            <div class="module-top">

                                <div class="module-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m10 4 10 10a4 4 0 0 1-6 6L4 10a4 4 0 0 1 6-6Z"/>
                                        <path d="m8 8 8 8"/>
                                    </svg>
                                </div>

                                <span class="module-arrow">↗</span>

                            </div>

                            <h4>Manajemen Obat</h4>

                            <p>
                                Mengelola data obat, kode,
                                satuan, dan status obat.
                            </p>

                            <span class="module-link">
                                BUKA MODUL →
                            </span>

                        </a>


                        <!-- STOK MASUK -->

                        <a href="{{ route('farmasi.stok.masuk') }}"
                           class="module-card">

                            <div class="module-top">

                                <div class="module-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 5v14"/>
                                        <path d="m5 12 7-7 7 7"/>
                                        <path d="M4 20h16"/>
                                    </svg>
                                </div>

                                <span class="module-arrow">↗</span>

                            </div>

                            <h4>Stok Masuk</h4>

                            <p>
                                Mencatat penerimaan obat,
                                batch, dan kedaluwarsa.
                            </p>

                            <span class="module-link">
                                BUKA MODUL →
                            </span>

                        </a>


                        <!-- MONITORING BATCH -->

                        <a href="{{ route('farmasi.stok.batch') }}"
                           class="module-card">

                            <div class="module-top">

                                <div class="module-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M4 5h16v14H4z"/>
                                        <path d="M4 10h16"/>
                                        <path d="M9 5v14"/>
                                    </svg>
                                </div>

                                <span class="module-arrow">↗</span>

                            </div>

                            <h4>Monitoring Batch</h4>

                            <p>
                                Memantau stok dan tanggal
                                kedaluwarsa setiap batch.
                            </p>

                            <span class="module-link">
                                BUKA MODUL →
                            </span>

                        </a>


                        <!-- STOK KELUAR -->
                        <a href="{{ route('farmasi.stok.keluar') }}" class="module-card">
                            <div class="module-top">
                                <div class="module-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 5v14"/>
                                        <path d="m19 12-7 7-7-7"/>
                                        <path d="M4 20h16"/>
                                    </svg>
                                </div>
                                <span class="module-arrow">↗</span>
                            </div>
                            <h4>Stok Keluar</h4>
                            <p>
                                Mencatat pengeluaran obat dengan
                                urutan batch berdasarkan FEFO.
                            </p>
                            <span class="module-link">BUKA MODUL →</span>
                        </a>


                        <!-- RIWAYAT MUTASI -->
                        <a href="{{ route('farmasi.stok.mutasi') }}" class="module-card">
                            <div class="module-top">
                                <div class="module-icon">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M3 12a9 9 0 1 0 3-6.7"/>
                                        <path d="M3 4v5h5"/>
                                        <path d="M12 7v5l3 2"/>
                                    </svg>
                                </div>
                                <span class="module-arrow">↗</span>
                            </div>
                            <h4>Riwayat Mutasi</h4>
                            <p>
                                Melihat catatan transaksi stok masuk
                                dan stok keluar.
                            </p>
                            <span class="module-link">BUKA MODUL →</span>
                        </a>


                    </div>

                </div>


                <!-- ALERT PANEL -->

                <div class="panel">

                    <div class="panel-heading">

                        <h3>Perhatian Persediaan</h3>

                        <span>Monitoring</span>

                    </div>


                    <div class="alert-item">

                        <div class="alert-icon warning">

                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>

                        </div>

                        <div class="alert-text">

                            <h4>Segera Kedaluwarsa</h4>

                            <p>
                                Batch dengan masa kedaluwarsa
                                dalam 30 hari ke depan.
                            </p>

                        </div>

                        <div class="alert-count">
                            {{ number_format($batchSegera ?? 0) }}
                        </div>

                    </div>


                    <div class="alert-item">

                        <div class="alert-icon danger">

                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v5"/>
                                <path d="M12 16h.01"/>
                            </svg>

                        </div>

                        <div class="alert-text">

                            <h4>Sudah Kedaluwarsa</h4>

                            <p>
                                Batch yang perlu dipisahkan
                                dan ditangani petugas farmasi.
                            </p>

                        </div>

                        <div class="alert-count">
                            {{ number_format($batchKedaluwarsa ?? 0) }}
                        </div>

                    </div>


                </div>


            </section>


            <!-- FOOTER -->

            <footer class="footer">

                <span>
                    © 2026 RS ANDALUCIA
                </span>

                <span>
                    Pharmacy Management System
                </span>

            </footer>


        </div>

    </main>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const kategoriLabels = @json($kategoriLabels ?? []);
    const kategoriValues = @json($kategoriValues ?? []);
    const batchStatusLabels = @json($batchStatusLabels ?? []);
    const batchStatusValues = @json($batchStatusValues ?? []);

    const palette = [
        '#101D35', '#D6AD42', '#B64A3A', '#4F8275',
        '#6D8F9A', '#A6B39A', '#B7832F', '#7C6B8A',
        '#C27C62', '#8793A3'
    ];

    if (typeof Chart === 'undefined') {
        document.querySelectorAll('.chart-container').forEach(function (element) {
            element.style.display = 'none';
        });
        document.querySelectorAll('.chart-empty').forEach(function (element) {
            element.style.display = 'flex';
            element.textContent = 'Grafik tidak dapat dimuat. Periksa koneksi internet untuk memuat Chart.js.';
        });
        return;
    }

    // Pie chart distribusi jenis obat per kategori.
    const kategoriCanvas = document.getElementById('kategoriObatChart');
    if (kategoriCanvas && kategoriLabels.length > 0) {
        new Chart(kategoriCanvas, {
            type: 'pie',
            data: {
                labels: kategoriLabels,
                datasets: [{
                    data: kategoriValues,
                    backgroundColor: kategoriLabels.map((_, index) => palette[index % palette.length]),
                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 8,
                            boxHeight: 8,
                            padding: 13,
                            color: '#526176',
                            font: { size: 10 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const values = context.dataset.data || [];
                                const total = values.reduce((sum, value) => sum + Number(value), 0);
                                const value = Number(context.raw) || 0;
                                const percentage = total ? ((value / total) * 100).toFixed(1) : '0.0';
                                return ' ' + context.label + ': ' + value + ' obat (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    } else {
        document.getElementById('kategoriChartContainer').style.display = 'none';
        document.getElementById('kategoriChartEmpty').style.display = 'flex';
    }

    // Grafik batang jumlah batch menurut status.
    const statusCanvas = document.getElementById('statusBatchChart');
    const hasBatchData = batchStatusValues.some(value => Number(value) > 0);

    if (statusCanvas && hasBatchData) {
        new Chart(statusCanvas, {
            type: 'bar',
            data: {
                labels: batchStatusLabels,
                datasets: [{
                    label: 'Jumlah batch',
                    data: batchStatusValues,
                    backgroundColor: ['#4F8275', '#D6AD42', '#B64A3A', '#8793A3'],
                    borderRadius: 6,
                    borderSkipped: false,
                    barThickness: 25
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ' ' + context.raw + ' batch';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#8490A0',
                            font: { size: 10 }
                        },
                        grid: { color: '#EEF0F3' }
                    },
                    y: {
                        ticks: {
                            color: '#526176',
                            font: { size: 10 }
                        },
                        grid: { display: false }
                    }
                }
            }
        });
    } else {
        document.getElementById('statusBatchChartContainer').style.display = 'none';
        document.getElementById('statusBatchChartEmpty').style.display = 'flex';
    }
});
</script>

</body>
</html>
