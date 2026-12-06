
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stok Keluar | RS ANDALUCIA</title>

    <style>
        :root {
            --navy: #101D35;
            --navy-light: #263750;
            --gold: #D6AD42;
            --ivory: #F6F3EC;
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
            font-family: "Segoe UI", Arial, sans-serif;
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
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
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
            text-align: center;
            flex-shrink: 0;
        }


        /* PROFILE */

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
        }

        .logout:hover {
            background: var(--navy-light);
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


        /* FEFO INFO */

        .fefo-info {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            background: #F0F3F7;
            border: 1px solid #DFE5ED;
            border-radius: 8px;
            padding: 17px 19px;
            margin-bottom: 21px;
        }

        .fefo-icon {
            width: 34px;
            height: 34px;
            border-radius: 7px;
            background: white;
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .fefo-info h3 {
            font-size: 11px;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .fefo-info p {
            font-size: 10px;
            color: #66758A;
            line-height: 1.7;
        }

        /* FORM */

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
        }

        .card-header h2 {
            font-size: 14px;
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
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 22px;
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
            min-height: 43px;
            padding: 11px 12px;
            border: 1px solid #E0E5EB;
            border-radius: 6px;
            font-size: 12px;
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

        .form-control.is-invalid {
            border-color: var(--red);
            background: #FFFAFA;
        }

        textarea.form-control {
            min-height: 95px;
            resize: vertical;
            line-height: 1.6;
        }

        .help-text {
            font-size: 9px;
            color: var(--muted);
            margin-top: 7px;
            line-height: 1.6;
        }

        .error-text {
            color: var(--red);
            font-size: 10px;
            margin-top: 6px;
        }

        /* STOCK PREVIEW */

        .stock-preview {
            margin-top: 10px;
            padding: 12px 14px;
            border-radius: 6px;
            background: #F0F5F1;
            color: var(--green);
            font-size: 10px;
            line-height: 1.6;
        }

        .stock-preview.empty {
            background: #FCEDEC;
            color: var(--red);
        }

        /* ACTIONS */

        .form-actions {
            display: flex;
            justify-content: flex-end;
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
                gap: 17px;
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


            .footer {
                flex-direction: column;
            }
        }

        @media(max-width: 420px) {
            .topbar-right {
                gap: 5px;
            }

            .date-label {
                display: none;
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
                    <span class="nav-icon">▦</span>
                    Dashboard
                </a>

                <a href="{{ route('farmasi.obat.index') }}"
                   class="nav-item {{ request()->routeIs('farmasi.obat.*') ? 'active' : '' }}">
                    <span class="nav-icon">◇</span>
                    Manajemen Obat
                </a>

                <a href="{{ route('farmasi.stok.masuk') }}"
                   class="nav-item {{ request()->routeIs('farmasi.stok.masuk*') ? 'active' : '' }}">
                    <span class="nav-icon">↑</span>
                    Stok Masuk
                </a>

                <a href="{{ route('farmasi.stok.batch') }}"
                   class="nav-item {{ request()->routeIs('farmasi.stok.batch') ? 'active' : '' }}">
                    <span class="nav-icon">▤</span>
                    Monitoring Batch
                </a>

                <a href="{{ route('farmasi.stok.keluar') }}"
                   class="nav-item {{ request()->routeIs('farmasi.stok.keluar*') ? 'active' : '' }}">
                    <span class="nav-icon">↓</span>
                    Stok Keluar
                </a>

                <a href="{{ route('farmasi.stok.mutasi') }}"
                   class="nav-item {{ request()->routeIs('farmasi.stok.mutasi') ? 'active' : '' }}">
                    <span class="nav-icon">◷</span>
                    Riwayat Mutasi
                </a>

                <a href="{{ route('farmasi.resep.index') }}"
                   class="nav-item {{ request()->routeIs('farmasi.resep.*') ? 'active' : '' }}">
                    <span class="nav-icon">Rx</span>
                    Resep Masuk
                </a>

            </nav>

        </div>


        <!-- PROFILE -->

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

        <header class="topbar">

            <div class="breadcrumb">
                RS ANDALUCIA /
                FARMASI /
                <strong>STOK KELUAR</strong>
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

            <!-- HEADING -->

            <section class="page-heading">

                <div>

                    <div class="eyebrow">
                        PHARMACY MANAGEMENT / INVENTORY CONTROL
                    </div>

                    <h1>Stok Keluar</h1>

                    <p>
                        Catat pengeluaran obat dengan sistem
                        First Expired, First Out (FEFO).
                    </p>

                </div>


            </section>


            <!-- SUCCESS -->

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif


            <!-- FEFO INFORMATION -->

            <div class="fefo-info">

                <div class="fefo-icon">
                    ↘
                </div>

                <div>

                    <h3>Pengeluaran Otomatis Menggunakan FEFO</h3>

                    <p>
                        Sistem akan mengambil obat dari batch
                        dengan tanggal kedaluwarsa paling dekat
                        terlebih dahulu. Batch yang sudah kedaluwarsa
                        otomatis tidak digunakan.
                    </p>

                </div>

            </div>


            <!-- FORM CARD -->

            <section class="form-card">

                <div class="card-header">

                    <div class="card-icon">
                        ↓
                    </div>

                    <div>

                        <h2>Informasi Pengeluaran Obat</h2>

                        <p>
                            Lengkapi data obat dan jumlah yang akan dikeluarkan.
                        </p>

                    </div>

                </div>


                <form action="{{ route('farmasi.stok.keluar.store') }}"
                      method="POST">

                    @csrf

                    <div class="form-body">

                        <div class="section-title">
                            DATA PENGELUARAN
                        </div>


                        <div class="form-grid">

                            <!-- OBAT -->

                            <div class="form-group full">

                                <label for="obat_id">
                                    Pilih Obat
                                    <span class="required">*</span>
                                </label>

                                <select
                                    name="obat_id"
                                    id="obat_id"
                                    class="form-control @error('obat_id') is-invalid @enderror"
                                    required
                                >

                                    <option value="">
                                        Pilih jenis obat
                                    </option>

                                    @foreach($obats as $obat)

                                        @php
                                            $stokLayak = (int) (
                                                $stokLayakPerObat[$obat->id] ?? 0
                                            );
                                        @endphp

                                        <option
                                            value="{{ $obat->id }}"
                                            data-stok="{{ $stokLayak }}"
                                            data-satuan="{{ $obat->satuan }}"
                                            {{ old('obat_id') == $obat->id ? 'selected' : '' }}
                                        >

                                            {{ $obat->kode_obat }}
                                            -
                                            {{ $obat->nama_obat }}

                                        </option>

                                    @endforeach

                                </select>

                                <div id="stokInfo" class="stock-preview">
                                    Pilih obat untuk melihat jumlah stok layak pakai.
                                </div>

                                @error('obat_id')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- JUMLAH -->

                            <div class="form-group">

                                <label for="jumlah">
                                    Jumlah Pengeluaran
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="jumlah"
                                    id="jumlah"
                                    class="form-control @error('jumlah') is-invalid @enderror"
                                    value="{{ old('jumlah') }}"
                                    min="1"
                                    max="1000000"
                                    placeholder="Masukkan jumlah obat"
                                    required
                                >

                                <div class="help-text">
                                    Masukkan jumlah sesuai satuan obat.
                                    Stok akan dikurangi otomatis berdasarkan FEFO.
                                </div>

                                @error('jumlah')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>


                            <!-- KETERANGAN -->

                            <div class="form-group">

                                <label for="keterangan">
                                    Keterangan
                                </label>

                                <textarea
                                    name="keterangan"
                                    id="keterangan"
                                    class="form-control @error('keterangan') is-invalid @enderror"
                                    placeholder="Contoh: Pengeluaran untuk pelayanan farmasi..."
                                >{{ old('keterangan') }}</textarea>

                                @error('keterangan')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>


                    <!-- ACTIONS -->

                    <div class="form-actions">

                        <div class="action-note">
                            Pastikan jumlah pengeluaran sesuai kebutuhan
                            dan stok layak pakai tersedia.
                        </div>

                        <div class="action-buttons">

                            <button type="submit"
                                    class="button button-primary">
                                Simpan Pengeluaran
                            </button>

                        </div>

                    </div>

                </form>

            </section>


            <!-- FOOTER -->

            <footer class="footer">

                <span>© 2026 RS ANDALUCIA</span>

                <span>Pharmacy Management System</span>

            </footer>

        </div>

    </main>

</div>


<!-- STOCK PREVIEW SCRIPT -->

<script>
    const obatSelect = document.getElementById('obat_id');
    const stokInfo = document.getElementById('stokInfo');
    const jumlahInput = document.getElementById('jumlah');

    function updateStockInfo() {

        const selected = obatSelect.options[obatSelect.selectedIndex];

        if (!selected || !selected.value) {

            stokInfo.textContent =
                'Pilih obat untuk melihat jumlah stok layak pakai.';

            stokInfo.classList.remove('empty');

            jumlahInput.removeAttribute('max');

            return;
        }

        const stok = Number(selected.dataset.stok || 0);
        const satuan = selected.dataset.satuan || '';

        stokInfo.textContent =
            'Stok layak pakai tersedia: ' + stok + ' ' + satuan +
            '. Batch kedaluwarsa tidak dihitung.';

        if (stok <= 0) {

            stokInfo.classList.add('empty');

            jumlahInput.max = 0;

        } else {

            stokInfo.classList.remove('empty');

            jumlahInput.max = stok;

        }
    }

    obatSelect.addEventListener('change', updateStockInfo);

    updateStockInfo();
</script>

</body>
</html>
