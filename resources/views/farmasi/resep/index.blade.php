<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Masuk | RS ANDALUCIA</title>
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
    --orange: #B7791F;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: var(--ivory);
    color: var(--text);
    min-height: 100vh;
}
a { color: inherit; text-decoration: none; }
button, input, select { font: inherit; }
.app { display: grid; grid-template-columns: 255px minmax(0, 1fr); min-height: 100vh; }
.sidebar {
    background: var(--navy); color: white; padding: 27px 19px 20px;
    display: flex; flex-direction: column; min-height: 100vh;
    position: sticky; top: 0; height: 100vh; overflow-y: auto;
}
.brand { display: flex; align-items: center; gap: 11px; padding: 0 5px 25px; border-bottom: 1px solid #344158; }
.brand-icon {
    width: 39px; height: 39px; background: var(--gold); color: var(--navy);
    border-radius: 8px; display: flex; align-items: center; justify-content: center;
    font-size: 25px; font-weight: 700; flex-shrink: 0;
}
.brand-name { font-size: 15px; font-weight: 700; }
.brand-subtitle { font-size: 8px; letter-spacing: 1px; color: #AEB9C9; margin-top: 4px; }
.nav-section { margin-top: 31px; }
.nav-label { color: #8290A6; font-size: 9px; font-weight: 700; letter-spacing: 1.5px; padding: 0 10px; margin-bottom: 12px; }
.nav-list { display: flex; flex-direction: column; gap: 5px; }
.nav-item {
    display: flex; align-items: center; gap: 12px; padding: 12px 11px;
    border-radius: 6px; color: #C2CCDA; font-size: 12px; transition: .2s;
}
.nav-item:hover { background: var(--navy-light); color: white; }
.nav-item.active { background: var(--navy-light); color: white; border-left: 3px solid var(--gold); padding-left: 8px; }
.nav-icon { width: 18px; text-align: center; flex-shrink: 0; }
.sidebar-bottom { margin-top: auto; padding-top: 20px; border-top: 1px solid #344158; }
.user-info { display: flex; align-items: center; gap: 11px; margin-bottom: 17px; }
.avatar {
    width: 37px; height: 37px; background: #34445E; color: var(--gold);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; flex-shrink: 0;
}
.user-name { font-size: 11px; font-weight: 600; }
.user-role { font-size: 9px; color: #AEB9C9; margin-top: 4px; }
.logout {
    width: 100%; padding: 11px; background: transparent; border: 1px solid #46536A;
    border-radius: 6px; color: #D5DCE5; font-size: 11px; cursor: pointer;
}
.logout:hover { background: var(--navy-light); }
.main { min-width: 0; }
.topbar {
    min-height: 70px; background: white; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 0 38px;
}
.breadcrumb { font-size: 11px; color: var(--muted); }
.breadcrumb strong { color: var(--navy); }
.topbar-right { display: flex; align-items: center; gap: 18px; }
.system-status { display: flex; align-items: center; gap: 7px; font-size: 10px; color: #64748B; }
.status-dot { width: 7px; height: 7px; border-radius: 50%; background: #4C9B73; }
.date-label { font-size: 10px; color: var(--muted); }
.content { max-width: 1180px; margin: auto; padding: 35px 38px; }
.eyebrow { color: var(--muted); font-size: 9px; letter-spacing: 1.8px; font-weight: 600; margin-bottom: 10px; }
.page-heading {
    display: flex; justify-content: space-between; align-items: flex-end;
    gap: 15px; margin-bottom: 25px;
}
.page-heading h1 { font-size: 27px; font-weight: 700; color: var(--navy); }
.page-heading p { color: var(--muted); font-size: 12px; margin-top: 8px; line-height: 1.7; }
.button {
    display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    padding: 11px 16px; border-radius: 6px; border: 1px solid transparent;
    font-size: 11px; font-weight: 600; cursor: pointer; white-space: nowrap; transition: .2s;
}
.button-primary { background: var(--navy); color: white; }
.button-primary:hover { background: var(--navy-light); }
.button-secondary { background: white; border-color: var(--border); color: #45546A; }
.button-secondary:hover { background: #F7F9FC; }
.button-danger { background: #B64A3A; color: white; }
.button-danger:hover { background: #963B2E; }
.alert { padding: 13px 16px; border-radius: 7px; margin-bottom: 18px; font-size: 11px; line-height: 1.7; }
.alert-success { background: #E8F5ED; color: #287A52; border: 1px solid #C8E8D3; }
.alert-danger { background: #FCEDEC; color: #A33F33; border: 1px solid #F1CECA; }
.alert-info { background: #F0F3F7; color: #52647A; border: 1px solid #DFE5ED; }
.stats-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 21px; }
.stat-card {
    background: white; border: 1px solid var(--border); border-radius: 8px;
    padding: 18px 19px; min-width: 0;
}
.stat-label { color: var(--muted); font-size: 10px; }
.stat-value { font-size: 27px; font-weight: 700; color: var(--navy); margin-top: 10px; }
.stat-note { font-size: 9px; color: var(--muted); margin-top: 4px; line-height: 1.5; }
.stat-card.warning .stat-value { color: var(--orange); }
.stat-card.success .stat-value { color: var(--green); }
.panel { background: white; border: 1px solid var(--border); border-radius: 9px; overflow: hidden; }
.panel-header {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 20px 23px; border-bottom: 1px solid var(--border);
}
.panel-header h2 { color: var(--navy); font-size: 14px; }
.panel-header p { color: var(--muted); font-size: 10px; margin-top: 5px; }
.filter-form {
    display: grid; grid-template-columns: minmax(220px, 1fr) 190px auto auto;
    gap: 9px; padding: 17px 22px; border-bottom: 1px solid var(--border);
    background: #FCFCFD;
}
.form-control {
    width: 100%; min-height: 40px; padding: 10px 12px;
    border: 1px solid #E0E5EB; border-radius: 6px; font-size: 11px;
    color: var(--text); background: white; outline: none;
}
.form-control:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(214,173,66,.10); }
.table-wrap { width: 100%; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 760px; }
thead { background: #F7F8FA; }
th {
    color: #64748B; font-size: 9px; font-weight: 700; letter-spacing: .5px;
    text-align: left; padding: 13px 15px; white-space: nowrap;
}
td { padding: 14px 15px; border-top: 1px solid #EEF0F3; font-size: 10px; vertical-align: middle; }
tbody tr:hover { background: #FCFCFD; }
.primary-text { font-size: 11px; font-weight: 700; color: var(--navy); }
.secondary-text { color: var(--muted); font-size: 9px; margin-top: 4px; line-height: 1.5; }
.badge {
    display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 20px;
    font-size: 9px; font-weight: 700; white-space: nowrap;
}
.badge.pending { background: #FFF5E4; color: #9A6414; }
.badge.success { background: #E8F5ED; color: #287A52; }
.badge.danger { background: #FCEDEC; color: #A33F33; }
.badge.neutral { background: #EEF1F5; color: #64748B; }
.action-link { color: #31577F; font-size: 10px; font-weight: 700; }
.action-link:hover { text-decoration: underline; }
.empty-state { text-align: center; padding: 45px 20px; }
.empty-icon {
    width: 46px; height: 46px; border-radius: 12px; margin: 0 auto 13px;
    display: flex; align-items: center; justify-content: center;
    background: #F1F3F6; color: var(--navy); font-size: 22px;
}
.empty-state h3 { color: var(--navy); font-size: 13px; }
.empty-state p { color: var(--muted); font-size: 10px; line-height: 1.7; margin-top: 7px; }
.pagination-wrap { padding: 17px 22px; border-top: 1px solid var(--border); }
.pagination-wrap nav { display: flex; justify-content: flex-end; }
.pagination-wrap svg { width: 15px; height: 15px; }
.pagination-wrap a, .pagination-wrap span {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 30px; min-height: 30px; padding: 5px 9px;
    border: 1px solid var(--border); font-size: 10px; background: white;
}
.pagination-wrap a:hover { background: #F7F9FC; }
.footer {
    margin-top: 30px; padding-top: 17px; border-top: 1px solid #E1E2E3;
    display: flex; justify-content: space-between; gap: 10px;
    color: var(--muted); font-size: 9px;
}
.detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px; margin-bottom: 18px; }
.info-card { background: white; border: 1px solid var(--border); border-radius: 8px; padding: 20px; min-width: 0; }
.info-card h3 { color: var(--navy); font-size: 12px; margin-bottom: 15px; }
.info-row { display: flex; justify-content: space-between; gap: 14px; padding: 9px 0; border-bottom: 1px solid #EEF0F3; font-size: 10px; }
.info-row:last-child { border-bottom: 0; }
.info-row span { color: var(--muted); }
.info-row strong { color: var(--text); text-align: right; font-weight: 600; }
.stock-ok { color: var(--green); font-weight: 700; }
.stock-low { color: var(--red); font-weight: 700; }
.note-box { background: #F7F8FA; border: 1px solid #E7EAF0; border-radius: 7px; padding: 14px; font-size: 10px; line-height: 1.7; color: #52647A; }
.detail-actions {
    display: flex; justify-content: space-between; align-items: center; gap: 12px;
    padding: 18px 22px; border-top: 1px solid var(--border); background: #FCFCFD;
}
@media(max-width: 1000px) {
    .app { grid-template-columns: 215px minmax(0, 1fr); }
    .content { padding: 27px 22px; }
    .topbar { padding: 0 22px; }
}
@media(max-width: 720px) {
    .app { display: block; }
    .sidebar { position: relative; height: auto; min-height: 0; padding: 18px; }
    .brand { padding-bottom: 17px; }
    .nav-section { margin-top: 20px; }
    .nav-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .sidebar-bottom { margin-top: 17px; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
    .user-info { margin-bottom: 0; }
    .sidebar-bottom form { width: 45%; }
    .topbar { min-height: 55px; padding: 10px 17px; }
    .content { padding: 25px 17px; }
    .page-heading { align-items: flex-start; flex-direction: column; }
    .page-heading h1 { font-size: 23px; }
    .stats-grid { grid-template-columns: 1fr; }
    .filter-form { grid-template-columns: 1fr 1fr; padding: 15px; }
    .filter-form .search-input { grid-column: 1 / -1; }
    .detail-grid { grid-template-columns: 1fr; }
    .detail-actions { align-items: stretch; flex-direction: column; }
    .footer { flex-direction: column; }
}
@media(max-width: 420px) {
    .topbar-right { gap: 5px; }
    .date-label { display: none; }
    .filter-form { grid-template-columns: 1fr; }
    .filter-form .search-input { grid-column: auto; }
}

    </style>
</head>
<body>
<div class="app">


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
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">▦</span> Dashboard
            </a>
            <a href="{{ route('farmasi.obat.index') }}" class="nav-item {{ request()->routeIs('farmasi.obat.*') ? 'active' : '' }}">
                <span class="nav-icon">◇</span> Manajemen Obat
            </a>
            <a href="{{ route('farmasi.stok.masuk') }}" class="nav-item {{ request()->routeIs('farmasi.stok.masuk*') ? 'active' : '' }}">
                <span class="nav-icon">↑</span> Stok Masuk
            </a>
            <a href="{{ route('farmasi.stok.batch') }}" class="nav-item {{ request()->routeIs('farmasi.stok.batch') ? 'active' : '' }}">
                <span class="nav-icon">▤</span> Monitoring Batch
            </a>
            <a href="{{ route('farmasi.stok.keluar') }}" class="nav-item {{ request()->routeIs('farmasi.stok.keluar*') ? 'active' : '' }}">
                <span class="nav-icon">↓</span> Stok Keluar
            </a>
            <a href="{{ route('farmasi.stok.mutasi') }}" class="nav-item {{ request()->routeIs('farmasi.stok.mutasi') ? 'active' : '' }}">
                <span class="nav-icon">◷</span> Riwayat Mutasi
            </a>
            <a href="{{ route('farmasi.resep.index') }}" class="nav-item {{ request()->routeIs('farmasi.resep.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span> Resep Masuk
            </a>
        </nav>
    </div>

    <div class="sidebar-bottom">
        <div class="user-info">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'F', 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name ?? 'Petugas Farmasi' }}</div>
                <div class="user-role">PETUGAS FARMASI</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Keluar dari Sistem</button>
        </form>
    </div>
</aside>


    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">RS ANDALUCIA / FARMASI / <strong>RESEP MASUK</strong></div>
            <div class="topbar-right">
                <div class="system-status"><span class="status-dot"></span> Sistem Aktif</div>
                <div class="date-label">{{ now()->format('d/m/Y') }}</div>
            </div>
        </header>

        <div class="content">
            <section class="page-heading">
                <div>
                    <div class="eyebrow">PHARMACY MANAGEMENT / PRESCRIPTION SERVICE</div>
                    <h1>Resep Masuk</h1>
                    <p>Kelola resep dari dokter, periksa ketersediaan obat, dan catat penyerahan obat kepada pasien.</p>
                </div>
            </section>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Permintaan belum dapat diproses:</strong>
                    <ul style="padding-left:18px; margin-top:6px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="stats-grid">
                <div class="stat-card warning">
                    <div class="stat-label">Resep Menunggu</div>
                    <div class="stat-value">{{ number_format($totalMenunggu) }}</div>
                    <div class="stat-note">Menunggu pemeriksaan petugas farmasi</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-label">Resep Diserahkan</div>
                    <div class="stat-value">{{ number_format($totalDiserahkan) }}</div>
                    <div class="stat-note">Sudah dicatat sebagai obat diserahkan</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Resep</div>
                    <div class="stat-value">{{ number_format($totalResep) }}</div>
                    <div class="stat-note">Seluruh resep yang tercatat dalam sistem</div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2>Daftar Antrean Resep</h2>
                        <p>Periksa identitas pasien, dokter pemeriksa, dan rincian obat.</p>
                    </div>
                    <span class="badge neutral">{{ $reseps->total() }} data</span>
                </div>

                <form action="{{ route('farmasi.resep.index') }}" method="GET" class="filter-form">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        class="form-control search-input"
                        placeholder="Cari nomor resep, nama pasien, atau nomor RM..."
                    >

                    <select name="status" class="form-control">
                        <option value="">Semua status</option>
                        <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ $status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="diserahkan" {{ $status === 'diserahkan' ? 'selected' : '' }}>Diserahkan</option>
                        <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    <button type="submit" class="button button-primary">Terapkan</button>
                    <a href="{{ route('farmasi.resep.index') }}" class="button button-secondary">Reset</a>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NOMOR RESEP</th>
                                <th>PASIEN</th>
                                <th>DOKTER</th>
                                <th>TANGGAL</th>
                                <th>JENIS OBAT</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reseps as $index => $resep)
                                @php
                                    $statusKey = strtolower((string) $resep->status);
                                    $statusClass = match ($statusKey) {
                                        'menunggu', 'diproses' => 'pending',
                                        'diserahkan', 'selesai' => 'success',
                                        'dibatalkan', 'ditolak' => 'danger',
                                        default => 'neutral',
                                    };
                                    $pasien = $resep->pemeriksaan?->pasien;
                                    $namaPasien = $pasien?->user?->name ?? 'Pasien tidak diketahui';
                                    $namaDokter = $resep->pemeriksaan?->dokter?->name ?? '-';
                                @endphp
                                <tr>
                                    <td>{{ $reseps->firstItem() + $index }}</td>
                                    <td>
                                        <div class="primary-text">{{ $resep->nomor_resep }}</div>
                                        <div class="secondary-text">ID resep: #{{ $resep->id }}</div>
                                    </td>
                                    <td>
                                        <div class="primary-text">{{ $namaPasien }}</div>
                                        <div class="secondary-text">No. RM: {{ $pasien?->nomor_rm ?? '-' }}</div>
                                    </td>
                                    <td>{{ $namaDokter }}</td>
                                    <td>{{ $resep->tanggal_resep?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $resep->details->count() }} jenis obat</td>
                                    <td><span class="badge {{ $statusClass }}">{{ ucfirst($resep->status) }}</span></td>
                                    <td>
                                        <a class="action-link" href="{{ route('farmasi.resep.show', $resep->id) }}">Lihat detail →</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-icon">▣</div>
                                            <h3>Belum Ada Resep</h3>
                                            <p>
                                                @if($search || $status)
                                                    Tidak ada resep yang sesuai dengan filter pencarian.
                                                @else
                                                    Resep yang dibuat dokter akan muncul otomatis di halaman ini.
                                                @endif
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reseps->hasPages())
                    <div class="pagination-wrap">{{ $reseps->links() }}</div>
                @endif
            </section>

            <footer class="footer">
                <span>© {{ date('Y') }} RS ANDALUCIA</span>
                <span>Medical Information System · Pharmacy Workspace</span>
            </footer>
        </div>
    </main>
</div>
</body>
</html>
