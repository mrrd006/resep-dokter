
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Obat | RS ANDALUCIA</title>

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


        /* USER */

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

        .content {
            max-width: 1400px;
            margin: auto;
            padding: 35px 38px;
        }

        /* PAGE HEADING */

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

        .button-group {
            display: flex;
            align-items: center;
        }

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
            background: #263750;
        }


        .button-edit {
            background: #EDF2F8;
            color: #31577F;
        }

        .button-edit:hover {
            background: #DFEAF6;
        }

        .button-disable {
            background: #FCEDEC;
            color: var(--red);
        }

        .button-disable:hover {
            background: #F7DEDB;
        }

        .button-restore {
            background: #E8F5ED;
            color: var(--green);
        }

        .button-restore:hover {
            background: #D9EFE1;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 11px;
            line-height: 1.6;
        }

        .alert-success {
            background: #E8F5ED;
            color: var(--green);
            border: 1px solid #C8E8D3;
        }

        .alert-error {
            background: #FCEDEC;
            color: var(--red);
            border: 1px solid #F3D0CC;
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
            color: var(--text);
            background: #FCFCFD;
        }

        .search-form input:focus {
            border-color: var(--gold);
            background: white;
        }

        .search-form button {
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 17px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
        }

        .search-form button:hover {
            background: var(--navy-light);
        }

        .clear-search {
            color: var(--muted);
            font-size: 10px;
            padding: 5px;
        }

        .clear-search:hover {
            color: var(--navy);
        }

        /* TABLE */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 950px;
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
            width: 55px;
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

        .medicine-category {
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

        /* STATUS */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .badge::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-active {
            background: #E8F5ED;
            color: var(--green);
        }

        .badge-inactive {
            background: #F0F2F4;
            color: #718096;
        }

        /* ACTION */

        .action-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-group form {
            margin: 0;
        }

        .action-group .button {
            padding: 7px 10px;
            font-size: 9px;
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

        .empty-state .button {
            margin-top: 17px;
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

        .pagination a,
        .pagination span {
            font-size: 11px;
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

            .button-group {
                width: 100%;
            }

            .button-group .button {
                flex: 1;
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

            .button-group {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .button-group .button {
                width: 100%;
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
                <strong>MANAJEMEN OBAT</strong>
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
                        PHARMACY MANAGEMENT / MASTER DATA
                    </div>

                    <h1>Manajemen Obat</h1>

                    <p>
                        Kelola data obat dan pantau persediaan
                        farmasi RS ANDALUCIA.
                    </p>

                </div>


                <div class="button-group">
                    <a href="{{ route('farmasi.obat.create') }}"
                       class="button button-primary">
                        + Tambah Obat
                    </a>
                </div>

            </section>


            <!-- FLASH MESSAGE -->

            @if(session('success'))

                <div class="alert alert-success">
                    ✓ {{ session('success') }}
                </div>

            @endif


            @if(session('error'))

                <div class="alert alert-error">
                    {{ session('error') }}
                </div>

            @endif


            @if($errors->any())

                <div class="alert alert-error">

                    <strong>Terjadi kesalahan:</strong>

                    <ul style="padding-left:18px; margin-top:5px;">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- MEDICINE TABLE -->

            <section class="table-card">


                <!-- TABLE HEADER -->

                <div class="table-header">

                    <div>

                        <h2>Daftar Persediaan Obat</h2>

                        <p>
                            Terdapat
                            <strong>{{ $obats->total() }}</strong>
                            jenis obat terdaftar dalam sistem.
                        </p>

                    </div>


                    <!-- SEARCH -->

                    <form action="{{ route('farmasi.obat.index') }}"
                          method="GET"
                          class="search-form">

                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? request('search') }}"
                            placeholder="Cari kode atau nama obat..."
                            aria-label="Cari obat"
                        >

                        <button type="submit">
                            Cari
                        </button>

                        @if(request('search'))

                            <a href="{{ route('farmasi.obat.index') }}"
                               class="clear-search">
                                Reset
                            </a>

                        @endif

                    </form>

                </div>


                <!-- TABLE -->

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>NO.</th>
                                <th>INFORMASI OBAT</th>
                                <th>KATEGORI</th>
                                <th>BENTUK SEDIAAN</th>
                                <th>TOTAL STOK</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($obats as $index => $obat)

                                <tr>


                                    <!-- NUMBER -->

                                    <td class="number-cell">
                                        {{ $obats->firstItem() + $index }}
                                    </td>


                                    <!-- MEDICINE INFORMATION -->

                                    <td>

                                        <div class="medicine-name">
                                            {{ $obat->nama_obat }}
                                        </div>

                                        <div class="medicine-code">
                                            Kode: {{ $obat->kode_obat }}
                                        </div>

                                    </td>


                                    <!-- CATEGORY -->

                                    <td class="medicine-category">
                                        {{ $obat->kategori ?? '-' }}
                                    </td>


                                    <!-- FORM -->

                                    <td>
                                        {{ $obat->bentuk_sediaan ?? '-' }}
                                    </td>


                                    <!-- STOCK -->

                                    <td>

                                        <div class="stock-number">
                                            {{ number_format($obat->batch_obats_sum_stok_tersedia ?? 0) }}
                                        </div>

                                        <div class="stock-unit">
                                            {{ $obat->satuan ?? '-' }}
                                        </div>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        @if($obat->aktif)

                                            <span class="badge badge-active">
                                                Aktif
                                            </span>

                                        @else

                                            <span class="badge badge-inactive">
                                                Nonaktif
                                            </span>

                                        @endif

                                    </td>


                                    <!-- ACTION -->

                                    <td>

                                        <div class="action-group">


                                            <a
                                                href="{{ route('farmasi.obat.edit', $obat->id) }}"
                                                class="button button-edit"
                                            >
                                                Edit
                                            </a>


                                            @if($obat->aktif)

                                                <form
                                                    action="{{ route('farmasi.obat.destroy', $obat->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan obat ini?')"
                                                >

                                                    @csrf

                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="button button-disable"
                                                    >
                                                        Nonaktifkan
                                                    </button>

                                                </form>


                                            @else

                                                <form
                                                    action="{{ route('farmasi.obat.restore', $obat->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin mengaktifkan kembali obat ini?')"
                                                >

                                                    @csrf

                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="button button-restore"
                                                    >
                                                        Aktifkan Kembali
                                                    </button>

                                                </form>

                                            @endif


                                        </div>

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="7">

                                        <div class="empty-state">

                                            <div class="empty-icon">
                                                +
                                            </div>

                                            @if(request('search'))

                                                <h3>Obat Tidak Ditemukan</h3>

                                                <p>
                                                    Tidak ada data obat yang cocok
                                                    dengan pencarian "{{ request('search') }}".
                                                </p>

                                                <a
                                                    href="{{ route('farmasi.obat.index') }}"
                                                    class="clear-search"
                                                >
                                                    Reset pencarian
                                                </a>

                                            @else

                                                <h3>Belum Ada Data Obat</h3>

                                                <p>
                                                    Silakan tambahkan data obat
                                                    untuk mulai mengelola persediaan.
                                                </p>

                                                <a
                                                    href="{{ route('farmasi.obat.create') }}"
                                                    class="button button-primary"
                                                >
                                                    + Tambah Obat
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

                @if($obats->hasPages())

                    <div class="pagination">

                        {{ $obats->appends(request()->query())->links() }}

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
