
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Obat | RS ANDALUCIA</title>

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

        .nav-tag {
            margin-left: auto;
            font-size: 8px;
            color: #A3AEC0;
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
            font-size: 18px;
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
            min-height: 105px;
            resize: vertical;
            line-height: 1.6;
        }

        .field-hint {
            font-size: 9px;
            color: var(--muted);
            margin-top: 6px;
            line-height: 1.5;
        }

        .error {
            color: var(--red);
            font-size: 10px;
            margin-top: 6px;
        }

        .form-control.is-invalid {
            border-color: var(--red);
            background: #FFFAFA;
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
        }

        .action-buttons {
            display: flex;
            gap: 9px;
        }

        /* VALIDATION SUMMARY */

        .alert-error {
            background: #FCEDEC;
            color: var(--red);
            border: 1px solid #F3D0CC;
            border-radius: 7px;
            padding: 14px 17px;
            margin-bottom: 20px;
            font-size: 11px;
            line-height: 1.7;
        }

        .alert-error ul {
            padding-left: 18px;
            margin-top: 5px;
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
                FARMACY WORKSPACE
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
                <strong>EDIT OBAT</strong>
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
                        PHARMACY MANAGEMENT / MASTER DATA
                    </div>

                    <h1>Edit Data Obat</h1>

                    <p>
                        Perbarui informasi obat yang sudah terdaftar
                        dalam sistem RS ANDALUCIA.
                    </p>

                </div>

                <a href="{{ route('farmasi.obat.index') }}"
                   class="button button-secondary">
                    ← Kembali ke Data Obat
                </a>

            </section>


            <!-- VALIDATION SUMMARY -->

            @if($errors->any())

                <div class="alert-error">

                    <strong>Periksa kembali data yang dimasukkan.</strong>

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- FORM CARD -->

            <section class="form-card">


                <div class="card-header">

                    <div class="card-icon">
                        ✎
                    </div>

                    <div>

                        <h2>Informasi Obat</h2>

                        <p>
                            Lengkapi informasi obat dengan benar.
                            Kolom bertanda (*) wajib diisi.
                        </p>

                    </div>

                </div>


                <form action="{{ route('farmasi.obat.update', $obat->id) }}"
                      method="POST">

                    @csrf

                    @method('PUT')


                    <div class="form-body">

                        <div class="section-title">
                            DATA IDENTITAS OBAT
                        </div>


                        <div class="form-grid">


                            <!-- KODE OBAT -->

                            <div class="form-group">

                                <label for="kode_obat">
                                    Kode Obat
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="kode_obat"
                                    name="kode_obat"
                                    class="form-control @error('kode_obat') is-invalid @enderror"
                                    value="{{ old('kode_obat', $obat->kode_obat) }}"
                                    placeholder="Masukkan kode obat"
                                    required
                                >

                                @error('kode_obat')
                                    <div class="error">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- NAMA OBAT -->

                            <div class="form-group">

                                <label for="nama_obat">
                                    Nama Obat
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="nama_obat"
                                    name="nama_obat"
                                    class="form-control @error('nama_obat') is-invalid @enderror"
                                    value="{{ old('nama_obat', $obat->nama_obat) }}"
                                    placeholder="Masukkan nama obat"
                                    required
                                >

                                @error('nama_obat')
                                    <div class="error">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- KATEGORI -->

                            <div class="form-group">

                                <label for="kategori">
                                    Kategori Obat
                                </label>

                                <input
                                    type="text"
                                    id="kategori"
                                    name="kategori"
                                    class="form-control @error('kategori') is-invalid @enderror"
                                    value="{{ old('kategori', $obat->kategori) }}"
                                    placeholder="Contoh: Antibiotik"
                                >

                                @error('kategori')
                                    <div class="error">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- BENTUK SEDIAAN -->

                            <div class="form-group">

                                <label for="bentuk_sediaan">
                                    Bentuk Sediaan
                                    <span class="required">*</span>
                                </label>

                                <select
                                    id="bentuk_sediaan"
                                    name="bentuk_sediaan"
                                    class="form-control @error('bentuk_sediaan') is-invalid @enderror"
                                    required
                                >

                                    <option value="">
                                        Pilih bentuk sediaan
                                    </option>

                                    @foreach([
                                        'Tablet',
                                        'Kapsul',
                                        'Kaplet',
                                        'Sirup',
                                        'Suspensi',
                                        'Salep',
                                        'Krim',
                                        'Tetes',
                                        'Injeksi',
                                        'Lainnya'
                                    ] as $bentuk)

                                        <option
                                            value="{{ $bentuk }}"
                                            {{ old('bentuk_sediaan', $obat->bentuk_sediaan) == $bentuk ? 'selected' : '' }}
                                        >
                                            {{ $bentuk }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('bentuk_sediaan')
                                    <div class="error">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- SATUAN -->

                            <div class="form-group">

                                <label for="satuan">
                                    Satuan
                                    <span class="required">*</span>
                                </label>

                                <select
                                    id="satuan"
                                    name="satuan"
                                    class="form-control @error('satuan') is-invalid @enderror"
                                    required
                                >

                                    <option value="">
                                        Pilih satuan
                                    </option>

                                    @foreach([
                                        'Tablet',
                                        'Kapsul',
                                        'Botol',
                                        'Strip',
                                        'Tube',
                                        'Ampul',
                                        'Vial',
                                        'Sachet'
                                    ] as $satuan)

                                        <option
                                            value="{{ $satuan }}"
                                            {{ old('satuan', $obat->satuan) == $satuan ? 'selected' : '' }}
                                        >
                                            {{ $satuan }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('satuan')
                                    <div class="error">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- STOK MINIMUM -->

                            <div class="form-group">

                                <label for="stok_minimum">
                                    Stok Minimum
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="stok_minimum"
                                    name="stok_minimum"
                                    min="0"
                                    class="form-control @error('stok_minimum') is-invalid @enderror"
                                    value="{{ old('stok_minimum', $obat->stok_minimum) }}"
                                    placeholder="Masukkan stok minimum"
                                    required
                                >

                                <div class="field-hint">
                                    Batas minimum persediaan untuk pemantauan stok.
                                </div>

                                @error('stok_minimum')
                                    <div class="error">{{ $message }}</div>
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
                                    placeholder="Tambahkan keterangan obat jika diperlukan..."
                                >{{ old('keterangan', $obat->keterangan) }}</textarea>

                                @error('keterangan')
                                    <div class="error">{{ $message }}</div>
                                @enderror

                            </div>


                        </div>

                    </div>


                    <!-- FORM ACTIONS -->

                    <div class="form-actions">

                        <div class="action-note">
                            Pastikan informasi sudah benar sebelum disimpan.
                        </div>

                        <div class="action-buttons">

                            <a href="{{ route('farmasi.obat.index') }}"
                               class="button button-secondary">
                                Batal
                            </a>

                            <button type="submit"
                                    class="button button-primary">
                                Simpan Perubahan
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
