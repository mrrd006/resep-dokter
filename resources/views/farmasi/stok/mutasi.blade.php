
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Mutasi | RS ANDALUCIA</title>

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
        }

        a {
            text-decoration: none;
            color: inherit;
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

        .nav-disabled {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 11px;
            color: #8290A6;
            font-size: 12px;
            opacity: .6;
        }

        .nav-icon {
            width: 18px;
            text-align: center;
        }

        .nav-tag {
            margin-left: auto;
            font-size: 8px;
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
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 27px;
            color: var(--navy);
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.7;
        }


        /* SUMMARY */

        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 23px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 20px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .summary-value {
            color: var(--navy);
            font-size: 27px;
            font-weight: 700;
        }

        .summary-card.in .summary-value {
            color: var(--green);
        }

        .summary-card.out .summary-value {
            color: var(--red);
        }

        .summary-description {
            font-size: 9px;
            color: var(--muted);
            margin-top: 7px;
        }

        /* TABLE CARD */

        .table-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .table-header {
            padding: 22px;
            border-bottom: 1px solid var(--border);
        }

        .table-header h2 {
            font-size: 14px;
            color: var(--navy);
        }

        .table-header p {
            font-size: 10px;
            color: var(--muted);
            margin-top: 5px;
        }

        /* FILTER */

        .filter-form {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr auto auto;
            gap: 9px;
            margin-top: 19px;
            align-items: center;
        }

        .filter-control {
            width: 100%;
            min-width: 0;
            padding: 10px 11px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #FCFCFD;
            color: var(--text);
            font-size: 10px;
            outline: none;
        }

        .filter-control:focus {
            border-color: var(--gold);
        }

        .filter-button {
            padding: 10px 15px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .reset-button {
            padding: 10px 12px;
            border: 1px solid var(--border);
            background: white;
            border-radius: 6px;
            color: var(--muted);
            font-size: 10px;
            text-align: center;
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
            padding: 15px;
            text-align: left;
            font-size: 9px;
            color: #65748A;
            font-weight: 700;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-top: 1px solid #EDF0F3;
            font-size: 10px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #FAFBFC;
        }

        .medicine-name {
            font-size: 11px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .subtext {
            font-size: 9px;
            color: var(--muted);
            margin-top: 4px;
        }

        .batch-number {
            font-weight: 600;
            color: #536176;
        }

        .date-cell {
            white-space: nowrap;
            color: #536176;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-in {
            background: #E8F5ED;
            color: var(--green);
        }

        .badge-out {
            background: #FCEDEC;
            color: var(--red);
        }

        .quantity {
            font-weight: 700;
            font-size: 12px;
        }

        .quantity.in {
            color: var(--green);
        }

        .quantity.out {
            color: var(--red);
        }

        .stock-value {
            font-weight: 600;
            color: var(--navy);
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-state h3 {
            font-size: 13px;
            color: var(--navy);
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 10px;
            color: var(--muted);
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

        @media(max-width: 1150px) {
            .filter-form {
                grid-template-columns: repeat(3, minmax(0, 1fr));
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

            .page-heading h1 {
                font-size: 23px;
            }

            .summary {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .filter-form input[name="search"] {
                grid-column: 1 / -1;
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

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-form input[name="search"] {
                grid-column: auto;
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
                <div class="brand-subtitle">MEDICAL INFORMATION SYSTEM</div>
            </div>
        </div>

        <div class="nav-section">

            <div class="nav-label">PHARMACY WORKSPACE</div>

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
                    <span class="nav-icon">▣</span>
                    Resep Masuk
                </a>

            </nav>

        </div>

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


    <!-- MAIN -->

    <main class="main">

        <header class="topbar">

            <div class="breadcrumb">
                RS ANDALUCIA / FARMASI /
                <strong>RIWAYAT MUTASI</strong>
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
                        PHARMACY MANAGEMENT / TRANSACTION HISTORY
                    </div>

                    <h1>Riwayat Mutasi Stok</h1>

                    <p>
                        Pantau seluruh aktivitas stok masuk dan stok keluar
                        yang tercatat di sistem.
                    </p>
                </div>


            </section>


            <!-- SUMMARY -->

            <section class="summary">

                <div class="summary-card">

                    <div class="summary-label">
                        TOTAL TRANSAKSI
                    </div>

                    <div class="summary-value">
                        {{ number_format($totalTransaksi) }}
                    </div>

                    <div class="summary-description">
                        Jumlah catatan transaksi sesuai filter
                    </div>

                </div>


                <div class="summary-card in">

                    <div class="summary-label">
                        TOTAL STOK MASUK
                    </div>

                    <div class="summary-value">
                        +{{ number_format($totalMasuk) }}
                    </div>

                    <div class="summary-description">
                        Akumulasi jumlah obat masuk
                    </div>

                </div>


                <div class="summary-card out">

                    <div class="summary-label">
                        TOTAL STOK KELUAR
                    </div>

                    <div class="summary-value">
                        -{{ number_format($totalKeluar) }}
                    </div>

                    <div class="summary-description">
                        Akumulasi jumlah obat keluar
                    </div>

                </div>

            </section>


            <!-- TABLE -->

            <section class="table-card">

                <div class="table-header">

                    <h2>Daftar Transaksi Stok</h2>

                    <p>
                        Menampilkan
                        {{ $mutasis->firstItem() ?? 0 }}
                        sampai
                        {{ $mutasis->lastItem() ?? 0 }}
                        dari
                        {{ $mutasis->total() }}
                        transaksi.
                    </p>


                    <!-- FILTER -->

                    <form action="{{ route('farmasi.stok.mutasi') }}"
                          method="GET"
                          class="filter-form">

                        <input
                            type="text"
                            name="search"
                            class="filter-control"
                            value="{{ request('search') }}"
                            placeholder="Cari obat, batch, petugas..."
                        >

                        <select name="jenis" class="filter-control">

                            <option value="">Semua transaksi</option>

                            <option value="masuk"
                                {{ request('jenis') === 'masuk' ? 'selected' : '' }}>
                                Stok Masuk
                            </option>

                            <option value="keluar"
                                {{ request('jenis') === 'keluar' ? 'selected' : '' }}>
                                Stok Keluar
                            </option>

                        </select>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="filter-control"
                            value="{{ request('tanggal_mulai') }}"
                            aria-label="Tanggal mulai"
                        >

                        <input
                            type="date"
                            name="tanggal_selesai"
                            class="filter-control"
                            value="{{ request('tanggal_selesai') }}"
                            aria-label="Tanggal selesai"
                        >

                        <button type="submit" class="filter-button">
                            Terapkan
                        </button>

                        <a href="{{ route('farmasi.stok.mutasi') }}"
                           class="reset-button">
                            Reset
                        </a>

                    </form>

                </div>


                <!-- TABLE CONTENT -->

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>WAKTU TRANSAKSI</th>
                                <th>OBAT</th>
                                <th>NOMOR BATCH</th>
                                <th>JENIS</th>
                                <th>JUMLAH</th>
                                <th>STOK SEBELUM</th>
                                <th>STOK SESUDAH</th>
                                <th>PETUGAS</th>
                                <th>KETERANGAN</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($mutasis as $index => $mutasi)

                                <tr>

                                    <td>
                                        {{ $mutasis->firstItem() + $index }}
                                    </td>

                                    <td class="date-cell">
                                        {{ $mutasi->tanggal_transaksi?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td>
                                        <div class="medicine-name">
                                            {{ $mutasi->batchObat?->obat?->nama_obat ?? 'Obat tidak ditemukan' }}
                                        </div>

                                        <div class="subtext">
                                            {{ $mutasi->batchObat?->obat?->kode_obat ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="batch-number">
                                            {{ $mutasi->batchObat?->nomor_batch ?? '-' }}
                                        </span>
                                    </td>

                                    <td>

                                        @if($mutasi->jenis === 'masuk')

                                            <span class="badge badge-in">
                                                STOK MASUK
                                            </span>

                                        @else

                                            <span class="badge badge-out">
                                                STOK KELUAR
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if($mutasi->jenis === 'masuk')

                                            <span class="quantity in">
                                                +{{ number_format($mutasi->jumlah) }}
                                            </span>

                                        @else

                                            <span class="quantity out">
                                                -{{ number_format($mutasi->jumlah) }}
                                            </span>

                                        @endif

                                        <div class="subtext">
                                            {{ $mutasi->batchObat?->obat?->satuan ?? '' }}
                                        </div>

                                    </td>

                                    <td>
                                        <span class="stock-value">
                                            {{ number_format($mutasi->stok_sebelum) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="stock-value">
                                            {{ number_format($mutasi->stok_sesudah) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $mutasi->user?->name ?? 'Pengguna tidak tersedia' }}
                                    </td>

                                    <td>
                                        {{ $mutasi->keterangan ?: '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="10">

                                        <div class="empty-state">

                                            <h3>Belum Ada Transaksi</h3>

                                            <p>
                                                Belum ditemukan riwayat mutasi
                                                sesuai pencarian atau filter.
                                            </p>

                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->

                @if($mutasis->hasPages())

                    <div class="pagination">
                        {{ $mutasis->links() }}
                    </div>

                @endif

            </section>


            <footer class="footer">

                <span>© 2026 RS ANDALUCIA</span>

                <span>Pharmacy Management System</span>

            </footer>

        </div>

    </main>

</div>

</body>
</html>
