
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Monitoring Batch | RS ANDALUCIA</title>

    <style>
        :root {
            --navy: #101D35;
            --navy-light: #263750;
            --gold: #D6AD42;
            --ivory: #F6F3EC;
            --white: #FFFFFF;
            --text: #202C3D;
            --muted: #8490A0;
            --border: #E8E9EC;
            --green: #32835C;
            --red: #B64A3A;
            --orange: #B7832F;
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

        button, input {
            font-family: inherit;
        }

        /* APP LAYOUT */

        .app {
            display: grid;
            grid-template-columns: 255px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* SIDEBAR */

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
            background: var(--navy-light);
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


        /* USER PROFILE */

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
            background: var(--navy-light);
            color: white;
        }

        /* MAIN */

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

        /* CONTENT */

        .content {
            max-width: 1450px;
            margin: auto;
            padding: 35px 38px;
        }

        .eyebrow {
            color: var(--muted);
            font-size: 9px;
            letter-spacing: 1.8px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.7px;
            color: var(--navy);
        }

        .page-heading p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px;
            line-height: 1.7;
        }

        /* BUTTONS */

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 14px;
            border-radius: 6px;
            border: 1px solid transparent;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s;
        }

        .button-primary {
            background: var(--navy);
            color: white;
        }

        .button-primary:hover {
            background: var(--navy-light);
        }

        .button-secondary {
            background: white;
            border-color: var(--border);
            color: var(--navy);
        }

        .button-secondary:hover {
            background: #F4F6F9;
        }

        /* SUMMARY */

        .summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 3px;
            height: 100%;
            background: #AAB4C2;
        }

        .summary-card.danger::before {
            background: var(--red);
        }

        .summary-card.warning::before {
            background: var(--orange);
        }

        .summary-card.success::before {
            background: var(--green);
        }

        .summary-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .summary-value {
            font-size: 29px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -.5px;
        }

        .summary-card.danger .summary-value {
            color: var(--red);
        }

        .summary-card.warning .summary-value {
            color: var(--orange);
        }

        .summary-card.success .summary-value {
            color: var(--green);
        }

        .summary-description {
            font-size: 9px;
            color: var(--muted);
            margin-top: 8px;
        }

        /* TABLE CARD */

        .table-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .table-header {
            padding: 22px 23px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            border-bottom: 1px solid var(--border);
        }

        .table-header h2 {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
        }

        .table-header p {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        /* SEARCH */

        .search-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-form input {
            width: 270px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 11px;
            outline: none;
            background: #FCFCFD;
        }

        .search-form input:focus {
            border-color: var(--gold);
            background: white;
        }

        .search-form button {
            padding: 10px 17px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
        }

        .search-form button:hover {
            background: var(--navy-light);
        }

        .reset-search {
            font-size: 10px;
            color: var(--muted);
        }

        .reset-search:hover {
            color: var(--navy);
        }

        /* TABLE */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        thead {
            background: #F8F9FB;
        }

        th {
            padding: 15px 16px;
            text-align: left;
            font-size: 9px;
            color: #65748A;
            font-weight: 700;
            letter-spacing: .6px;
            white-space: nowrap;
        }

        td {
            padding: 15px 16px;
            border-top: 1px solid #EDF0F3;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr {
            transition: .15s;
        }

        tbody tr:hover {
            background: #FAFBFC;
        }

        .number-cell {
            color: var(--muted);
        }

        .medicine-name {
            font-size: 12px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .medicine-code {
            font-size: 9px;
            color: var(--muted);
        }

        .batch-number {
            font-weight: 700;
            color: #42516A;
        }

        .date-cell {
            white-space: nowrap;
            color: #536176;
        }

        .stock-number {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
        }

        .stock-unit {
            color: var(--muted);
            font-size: 9px;
            margin-top: 3px;
        }

        /* REMAINING DAYS */

        .remaining {
            font-size: 10px;
            font-weight: 600;
            color: var(--green);
            white-space: nowrap;
        }

        .remaining.warning {
            color: var(--orange);
        }

        .remaining.danger {
            color: var(--red);
        }

        .remaining.neutral {
            color: #718096;
        }

        /* STATUS */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-success {
            background: #E8F5ED;
            color: var(--green);
        }

        .badge-warning {
            background: #FFF5E3;
            color: #A87926;
        }

        .badge-danger {
            background: #FCEDEC;
            color: var(--red);
        }

        .badge-muted {
            background: #F0F2F4;
            color: #718096;
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #F1F3F6;
            border-radius: 50%;
            color: #64748B;
            font-size: 20px;
        }

        .empty-state h3 {
            font-size: 13px;
            color: var(--navy);
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 10px;
            color: var(--muted);
            line-height: 1.7;
        }

        /* PAGINATION */

        .pagination {
            padding: 17px 22px;
            border-top: 1px solid var(--border);
            overflow-x: auto;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .pagination p {
            font-size: 10px;
            color: var(--muted);
        }

        .pagination svg {
            width: 16px;
            height: 16px;
        }

        .pagination nav > div {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .pagination nav a,
        .pagination nav span[aria-current] {
            padding: 7px 10px;
            border-radius: 5px;
            font-size: 11px;
        }

        .pagination nav a:hover {
            background: #EDF1F6;
        }

        .pagination nav span[aria-current] span {
            background: var(--navy);
            color: white;
            padding: 7px 10px;
            border-radius: 5px;
        }

        /* FOOTER */

        .footer {
            margin-top: 30px;
            padding-top: 17px;
            border-top: 1px solid #E1E2E3;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--muted);
            font-size: 9px;
        }

        /* RESPONSIVE */

        @media(max-width: 1150px) {
            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .table-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                flex: 1;
                min-width: 0;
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

            .page-heading h1 {
                font-size: 23px;
            }


            .summary-card {
                padding: 15px;
            }

            .summary-value {
                font-size: 25px;
            }

            .table-header {
                padding: 19px 16px;
            }

            .search-form {
                flex-wrap: wrap;
            }

            .search-form button {
                padding: 10px 14px;
            }

            .footer {
                flex-direction: column;
            }
        }

        @media(max-width: 420px) {
            .topbar-right {
                gap: 5px;
            }

            .system-status {
                font-size: 9px;
            }

            .date-label {
                display: none;
            }

            .summary {
                gap: 10px;
            }

            .summary-card {
                padding: 13px;
            }

            .summary-label {
                font-size: 9px;
            }

            .summary-value {
                font-size: 22px;
            }

            .summary-description {
                font-size: 8px;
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
                            <path d="m5 12 7 7 7-7"/>
                            <path d="M4 4h16"/>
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
                                            <path d="M7 3h7l4 4v14H7z"/>
                                            <path d="M14 3v5h5"/>
                                            <path d="M10 13h5"/>
                                            <path d="M10 17h5"/>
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
                    {{ strtoupper(substr(auth()->user()->name ?? 'F', 0, 1)) }}
                </div>

                <div>

                    <div class="user-name">
                        {{ auth()->user()->name ?? 'Petugas Farmasi' }}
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


    <!-- MAIN CONTENT -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="breadcrumb">
                RS ANDALUCIA /
                FARMASI /
                <strong>MONITORING BATCH</strong>
            </div>

            <div class="topbar-right">

                <div class="system-status">
                    <span class="status-dot"></span>
                    Sistem Aktif
                </div>

                <div class="date-label">
                    {{ now()->format('d/m/Y') }}
                </div>

            </div>

        </header>


        <div class="content">


            <!-- PAGE HEADING -->

            <section class="page-heading">

                <div>

                    <div class="eyebrow">
                        PHARMACY MANAGEMENT / INVENTORY CONTROL
                    </div>

                    <h1>Monitoring Batch Obat</h1>

                    <p>
                        Pantau persediaan dan tanggal kedaluwarsa
                        setiap batch obat RS ANDALUCIA.
                    </p>

                </div>



            </section>


            <!-- SUMMARY -->

            <section class="summary">


                <div class="summary-card">

                    <div class="summary-label">
                        TOTAL BATCH
                    </div>

                    <div class="summary-value">
                        {{ $totalBatch }}
                    </div>

                    <div class="summary-description">
                        Seluruh batch terdaftar
                    </div>

                </div>


                <div class="summary-card danger">

                    <div class="summary-label">
                        BATCH KEDALUWARSA
                    </div>

                    <div class="summary-value">
                        {{ $batchKedaluwarsa }}
                    </div>

                    <div class="summary-description">
                        Perlu penanganan farmasi
                    </div>

                </div>


                <div class="summary-card warning">

                    <div class="summary-label">
                        SEGERA KEDALUWARSA
                    </div>

                    <div class="summary-value">
                        {{ $batchSegera }}
                    </div>

                    <div class="summary-description">
                        Dalam 30 hari ke depan
                    </div>

                </div>


                <div class="summary-card success">

                    <div class="summary-label">
                        STOK HABIS
                    </div>

                    <div class="summary-value">
                        {{ $stokHabis }}
                    </div>

                    <div class="summary-description">
                        Batch dengan stok nol
                    </div>

                </div>


            </section>


            <!-- TABLE CARD -->

            <section class="table-card">


                <!-- TABLE HEADER -->

                <div class="table-header">

                    <div>

                        <h2>Daftar Batch Obat</h2>

                        <p>
                            Total
                            <strong>{{ $batches->total() }}</strong>
                            data batch ditemukan.
                        </p>

                    </div>


                    <!-- SEARCH -->

                    <form action="{{ route('farmasi.stok.batch') }}"
                          method="GET"
                          class="search-form">

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari obat atau nomor batch..."
                        >

                        <button type="submit">
                            Cari
                        </button>

                        @if(request('search'))

                            <a href="{{ route('farmasi.stok.batch') }}"
                               class="reset-search">
                                Reset
                            </a>

                        @endif

                    </form>

                </div>


                <!-- TABLE CONTENT -->

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>NO.</th>
                                <th>NAMA OBAT</th>
                                <th>NOMOR BATCH</th>
                                <th>TANGGAL MASUK</th>
                                <th>KEDALUWARSA</th>
                                <th>SISA WAKTU</th>
                                <th>STOK TERSEDIA</th>
                                <th>STATUS</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($batches as $index => $batch)

                                @php
                                    $hariTersisa = (int) today()->diffInDays(
                                        $batch->tanggal_kedaluwarsa,
                                        false
                                    );
                                @endphp


                                <tr>


                                    <!-- NUMBER -->

                                    <td class="number-cell">
                                        {{ $batches->firstItem() + $index }}
                                    </td>


                                    <!-- MEDICINE -->

                                    <td>

                                        <div class="medicine-name">
                                            {{ $batch->obat->nama_obat ?? '-' }}
                                        </div>

                                        <div class="medicine-code">
                                            {{ $batch->obat->kode_obat ?? '-' }}
                                        </div>

                                    </td>


                                    <!-- BATCH NUMBER -->

                                    <td>
                                        <span class="batch-number">
                                            {{ $batch->nomor_batch }}
                                        </span>
                                    </td>


                                    <!-- ENTRY DATE -->

                                    <td class="date-cell">
                                        {{ $batch->tanggal_masuk->format('d/m/Y') }}
                                    </td>


                                    <!-- EXPIRY DATE -->

                                    <td class="date-cell">
                                        {{ $batch->tanggal_kedaluwarsa->format('d/m/Y') }}
                                    </td>


                                    <!-- REMAINING DAYS -->

                                    <td>

                                        @if($hariTersisa <= 0)

                                            <span class="remaining danger">
                                                Lewat {{ abs($hariTersisa) }} hari
                                            </span>

                                        @elseif($hariTersisa <= 30)

                                            <span class="remaining warning">
                                                {{ $hariTersisa }} hari lagi
                                            </span>

                                        @else

                                            <span class="remaining">
                                                {{ $hariTersisa }} hari lagi
                                            </span>

                                        @endif

                                    </td>


                                    <!-- STOCK -->

                                    <td>

                                        <div class="stock-number">
                                            {{ number_format($batch->stok_tersedia) }}
                                        </div>

                                        <div class="stock-unit">
                                            {{ $batch->obat->satuan ?? '' }}
                                        </div>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        @if($hariTersisa <= 0)

                                            <span class="badge badge-danger">
                                                Kedaluwarsa
                                            </span>

                                        @elseif($batch->stok_tersedia <= 0)

                                            <span class="badge badge-muted">
                                                Stok Habis
                                            </span>

                                        @elseif($hariTersisa <= 30)

                                            <span class="badge badge-warning">
                                                Segera Kedaluwarsa
                                            </span>

                                        @else

                                            <span class="badge badge-success">
                                                Aman
                                            </span>

                                        @endif

                                    </td>


                                </tr>


                            @empty

                                <tr>

                                    <td colspan="8">

                                        <div class="empty-state">

                                            <div class="empty-icon">
                                                +
                                            </div>

                                            @if(request('search'))

                                                <h3>Batch Tidak Ditemukan</h3>

                                                <p>
                                                    Tidak ada batch yang cocok
                                                    dengan pencarian "{{ request('search') }}".
                                                </p>

                                            @else

                                                <h3>Belum Ada Data Batch</h3>

                                                <p>
                                                    Silakan catat stok masuk untuk
                                                    mulai membuat data batch obat.
                                                </p>

                                                <a
                                                    href="{{ route('farmasi.stok.masuk') }}"
                                                    class="button button-primary"
                                                    style="margin-top:16px;"
                                                >
                                                    + Catat Stok Masuk
                                                </a>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->

                @if($batches->hasPages())

                    <div class="pagination">

                        {{ $batches->appends(request()->query())->links() }}

                    </div>

                @endif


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

</body>
</html>
