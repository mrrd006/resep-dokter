
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stok Masuk | RS ANDALUCIA</title>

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

        button, input, select, textarea {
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
            max-width: 1100px;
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
            gap: 15px;
            margin-bottom: 26px;
        }

        .page-heading h1 {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.7px;
            color: var(--navy);
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.7;
        }

        /* BUTTONS */

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 16px;
            border-radius: 6px;
            border: 1px solid transparent;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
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
            color: var(--navy);
            border-color: var(--border);
        }

        .button-secondary:hover {
            background: #F4F6F9;
        }

        .button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        /* ALERT */

        .alert {
            padding: 14px 17px;
            border-radius: 7px;
            margin-bottom: 19px;
            font-size: 11px;
            line-height: 1.7;
        }

        .alert-success {
            background: #E8F5ED;
            color: #287A52;
            border: 1px solid #C8E8D3;
        }

        .alert-error {
            background: #FCEDEC;
            color: var(--red);
            border: 1px solid #F3D0CC;
        }

        .alert-error ul {
            padding-left: 18px;
            margin-top: 5px;
        }

        /* FORM CARD */

        .form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .card-header {
            padding: 23px 26px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .card-icon {
            width: 39px;
            height: 39px;
            background: #F1F3F6;
            color: var(--navy);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .card-header h2 {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
        }

        .card-header p {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
            line-height: 1.5;
        }

        .form-body {
            padding: 27px 26px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 19px;
            padding-bottom: 11px;
            border-bottom: 1px solid #EEF0F3;
            letter-spacing: .3px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 22px;
            row-gap: 19px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #3D4A5E;
            margin-bottom: 8px;
        }

        .required {
            color: var(--red);
        }

        .form-control {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #E0E5EB;
            border-radius: 6px;
            font-size: 11px;
            color: var(--text);
            background: #FCFCFD;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--gold);
            background: white;
            box-shadow: 0 0 0 3px rgba(214,173,66,.10);
        }

        .form-control::placeholder {
            color: #ADB6C2;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-control.is-invalid {
            border-color: var(--red);
            background: #FFFAFA;
        }

        .help-text {
            font-size: 9px;
            color: var(--muted);
            margin-top: 6px;
            line-height: 1.6;
        }

        .error-text {
            color: var(--red);
            font-size: 10px;
            margin-top: 6px;
        }

        /* EMPTY OBAT */

        .empty-notice {
            padding: 14px 17px;
            border-radius: 7px;
            margin-bottom: 19px;
            background: #FFF5E3;
            color: #936D29;
            border: 1px solid #F0DFB8;
            font-size: 11px;
            line-height: 1.7;
        }

        /* FORM ACTIONS */

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 19px 26px;
            border-top: 1px solid var(--border);
            background: #FCFCFD;
        }

        .action-note {
            font-size: 9px;
            color: var(--muted);
            line-height: 1.6;
        }

        .action-buttons {
            display: flex;
            gap: 9px;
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

            .page-heading h1 {
                font-size: 23px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                row-gap: 17px;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-body {
                padding: 21px 17px;
            }

            .card-header {
                padding: 19px 17px;
            }

            .form-actions {
                padding: 17px;
                align-items: stretch;
                flex-direction: column;
            }

            .action-buttons {
                width: 100%;
            }

            .action-buttons .button {
                flex: 1;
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

            .action-buttons {
                flex-direction: column-reverse;
            }

            .action-buttons .button {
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
                <strong>STOK MASUK</strong>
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


        <!-- CONTENT -->

        <div class="content">


            <!-- PAGE HEADING -->

            <section class="page-heading">

                <div>

                    <div class="eyebrow">
                        PHARMACY MANAGEMENT / INVENTORY CONTROL
                    </div>

                    <h1>Stok Masuk</h1>

                    <p>
                        Catat penerimaan obat beserta nomor batch
                        dan tanggal kedaluwarsa.
                    </p>

                </div>


            </section>


            <!-- SUCCESS MESSAGE -->

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif


            <!-- EMPTY MEDICINE NOTICE -->

            @if($obats->isEmpty())

                <div class="empty-notice">

                    <strong>Belum ada obat aktif.</strong>

                    <p>
                        Tambahkan data obat terlebih dahulu melalui
                        menu Manajemen Obat sebelum mencatat stok masuk.
                    </p>

                    <a href="{{ route('farmasi.obat.index') }}"
                       class="button button-secondary"
                       style="margin-top:12px;">
                        Buka Manajemen Obat
                    </a>

                </div>

            @endif


            <!-- FORM CARD -->

            <section class="form-card">


                <div class="card-header">

                    <div class="card-icon">
                        +
                    </div>

                    <div>

                        <h2>Informasi Penerimaan Obat</h2>

                        <p>
                            Masukkan data penerimaan sesuai dokumen
                            dan kemasan obat yang diterima.
                        </p>

                    </div>

                </div>


                <form action="{{ route('farmasi.stok.masuk.store') }}"
                      method="POST">

                    @csrf


                    <div class="form-body">

                        <div class="section-title">
                            DATA PENERIMAAN OBAT
                        </div>


                        <div class="form-grid">


                            <!-- PILIH OBAT -->

                            <div class="form-group full">

                                <label for="obat_id">
                                    Pilih Obat
                                    <span class="required">*</span>
                                </label>

                                <select
                                    id="obat_id"
                                    name="obat_id"
                                    class="form-control @error('obat_id') is-invalid @enderror"
                                    required
                                    {{ $obats->isEmpty() ? 'disabled' : '' }}
                                >

                                    <option value="">
                                        Pilih jenis obat
                                    </option>

                                    @foreach($obats as $obat)

                                        <option
                                            value="{{ $obat->id }}"
                                            {{ old('obat_id') == $obat->id ? 'selected' : '' }}
                                        >
                                            {{ $obat->kode_obat }} -
                                            {{ $obat->nama_obat }}
                                            ({{ $obat->satuan }})
                                        </option>

                                    @endforeach

                                </select>

                                <div class="help-text">
                                    Pilih obat yang akan ditambahkan
                                    ke persediaan farmasi.
                                </div>

                                @error('obat_id')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- NOMOR BATCH -->

                            <div class="form-group">

                                <label for="nomor_batch">
                                    Nomor Batch
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="nomor_batch"
                                    name="nomor_batch"
                                    class="form-control @error('nomor_batch') is-invalid @enderror"
                                    value="{{ old('nomor_batch') }}"
                                    placeholder="Contoh: PCM001"
                                    maxlength="50"
                                    required
                                >

                                <div class="help-text">
                                    Masukkan nomor batch sesuai kemasan obat.
                                </div>

                                @error('nomor_batch')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- JUMLAH -->

                            <div class="form-group">

                                <label for="jumlah">
                                    Jumlah Obat Masuk
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="jumlah"
                                    name="jumlah"
                                    class="form-control @error('jumlah') is-invalid @enderror"
                                    value="{{ old('jumlah') }}"
                                    placeholder="Contoh: 100"
                                    min="1"
                                    max="1000000"
                                    required
                                >

                                <div class="help-text">
                                    Jumlah mengikuti satuan obat yang dipilih.
                                </div>

                                @error('jumlah')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- TANGGAL MASUK -->

                            <div class="form-group">

                                <label for="tanggal_masuk">
                                    Tanggal Masuk
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="date"
                                    id="tanggal_masuk"
                                    name="tanggal_masuk"
                                    class="form-control @error('tanggal_masuk') is-invalid @enderror"
                                    value="{{ old('tanggal_masuk', now()->toDateString()) }}"
                                    max="{{ now()->toDateString() }}"
                                    required
                                >

                                @error('tanggal_masuk')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- TANGGAL KEDALUWARSA -->

                            <div class="form-group">

                                <label for="tanggal_kedaluwarsa">
                                    Tanggal Kedaluwarsa
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="date"
                                    id="tanggal_kedaluwarsa"
                                    name="tanggal_kedaluwarsa"
                                    class="form-control @error('tanggal_kedaluwarsa') is-invalid @enderror"
                                    value="{{ old('tanggal_kedaluwarsa') }}"
                                    min="{{ now()->addDay()->toDateString() }}"
                                    required
                                >

                                <div class="help-text">
                                    Masukkan tanggal kedaluwarsa
                                    yang tertera pada kemasan obat.
                                </div>

                                @error('tanggal_kedaluwarsa')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- KETERANGAN -->

                            <div class="form-group full">

                                <label for="keterangan">
                                    Keterangan
                                </label>

                                <textarea
                                    id="keterangan"
                                    name="keterangan"
                                    class="form-control @error('keterangan') is-invalid @enderror"
                                    placeholder="Contoh: Penerimaan obat dari distributor..."
                                >{{ old('keterangan') }}</textarea>

                                @error('keterangan')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>


                        </div>

                    </div>


                    <!-- FORM ACTIONS -->

                    <div class="form-actions">

                        <div class="action-note">
                            Periksa nomor batch, jumlah, dan tanggal kedaluwarsa sebelum menyimpan.
                        </div>

                        <div class="action-buttons">

                            <button
                                type="submit"
                                class="button button-primary"
                                {{ $obats->isEmpty() ? 'disabled' : '' }}
                            >
                                Simpan Stok Masuk
                            </button>

                        </div>

                    </div>


                </form>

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
