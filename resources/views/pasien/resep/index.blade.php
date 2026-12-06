
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Saya | RS ANDALUCIA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #26364a;
        }

        :root {
            --navy: #173B63;
            --gold: #D6AD42;
            --muted: #78889a;
            --border: #e5ebf1;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1150px;
            margin: auto;
            min-height: 75px;
            padding: 12px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: var(--gold);
            border-radius: 10px;
            font-size: 27px;
            font-weight: bold;
        }

        .brand-name {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: .5px;
        }

        .brand-sub {
            font-size: 9px;
            color: var(--muted);
            margin-top: 4px;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 11px;
            color: #718096;
            font-weight: 600;
        }

        .nav-links a.active,
        .nav-links a:hover {
            color: var(--navy);
        }

        .logout {
            border: 1px solid var(--border);
            background: white;
            padding: 9px 13px;
            border-radius: 7px;
            color: var(--navy);
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .container {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 22px;
        }

        .breadcrumb {
            font-size: 10px;
            color: var(--muted);
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: var(--navy);
            text-decoration: none;
            font-weight: bold;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .eyebrow {
            font-size: 9px;
            color: #ad8426;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        h1 {
            color: var(--navy);
            font-size: 26px;
        }

        .description {
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px;
            line-height: 1.7;
        }

        .back-button {
            display: inline-block;
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 15px;
            color: var(--navy);
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .summary {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 16px 20px;
            min-width: 155px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 10px;
        }

        .summary-value {
            font-size: 21px;
            font-weight: bold;
            color: var(--navy);
            margin-top: 7px;
        }

        .prescription-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 22px;
            margin-bottom: 15px;
        }

        .prescription-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--border);
        }

        .prescription-number {
            font-size: 13px;
            font-weight: bold;
            color: var(--navy);
        }

        .prescription-meta {
            font-size: 10px;
            color: var(--muted);
            margin-top: 7px;
            line-height: 1.7;
        }

        .status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .menunggu, .diproses {
            background: #fff5dc;
            color: #936b17;
        }

        .diserahkan, .selesai {
            background: #e8f6ed;
            color: #24734e;
        }

        .ditolak, .dibatalkan {
            background: #fceeee;
            color: #a33b3b;
        }

        .medicine-heading {
            font-size: 11px;
            color: var(--navy);
            font-weight: bold;
            margin: 18px 0 12px;
        }

        .medicine {
            padding: 14px;
            border: 1px solid #e7edf4;
            border-radius: 8px;
            background: #f7f9fc;
            margin-bottom: 9px;
        }

        .medicine-name {
            font-size: 12px;
            font-weight: bold;
            color: var(--navy);
        }

        .medicine-info {
            font-size: 10px;
            color: #64748b;
            line-height: 1.9;
            margin-top: 7px;
        }

        .note {
            margin-top: 12px;
            font-size: 10px;
            color: var(--muted);
            line-height: 1.7;
        }

        .empty {
            background: white;
            border: 1px dashed #cbd5e1;
            border-radius: 11px;
            padding: 45px 20px;
            text-align: center;
        }

        .empty h3 {
            font-size: 14px;
            color: var(--navy);
        }

        .empty p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 9px;
            line-height: 1.7;
        }

        .pagination {
            margin-top: 20px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 9px;
            padding: 30px 10px;
        }

        @media(max-width: 700px) {
            .nav-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
                gap: 12px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .prescription-header {
                flex-direction: column;
            }

            .summary {
                flex-wrap: wrap;
            }

            .summary-card {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="nav-inner">

        <div class="brand">
            <div class="brand-icon">+</div>

            <div>
                <div class="brand-name">RS ANDALUCIA</div>
                <div class="brand-sub">PORTAL LAYANAN PASIEN</div>
            </div>
        </div>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>

            <a href="{{ route('pasien.resep.index') }}" class="active">
                Resep Saya
            </a>

            <a href="{{ route('pasien.obat.index') }}">
                Informasi Obat
            </a>

            <a href="{{ route('pasien.riwayat.index') }}">
                Riwayat
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">Keluar</button>
            </form>
        </div>

    </div>
</header>


<main class="container">

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        / Resep Saya
    </div>


    <div class="page-heading">

        <div>
            <div class="eyebrow">LAYANAN FARMASI</div>

            <h1>Resep Saya</h1>

            <p class="description">
                Lihat resep dokter, rincian obat, dosis,
                aturan pemakaian, dan status penyerahan obat.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-button">
            ← Kembali ke Dashboard
        </a>

    </div>


    <div class="summary">

        <div class="summary-card">
            <div class="summary-label">Total Resep</div>

            <div class="summary-value">
                {{ $reseps->total() }}
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Nomor Rekam Medis</div>

            <div class="summary-value" style="font-size:14px">
                {{ $pasien->nomor_rm }}
            </div>
        </div>

    </div>


    @forelse ($reseps as $resep)

        @php
            $statusKey = strtolower($resep->status ?? 'menunggu');

            $statusClass = in_array($statusKey, [
                'menunggu',
                'diproses',
                'diserahkan',
                'selesai',
                'ditolak',
                'dibatalkan'
            ]) ? $statusKey : 'menunggu';
        @endphp


        <article class="prescription-card">

            <div class="prescription-header">

                <div>

                    <div class="prescription-number">
                        {{ $resep->nomor_resep ?? 'Resep tanpa nomor' }}
                    </div>

                    <div class="prescription-meta">

                        Tanggal:
                        {{ $resep->tanggal_resep
                            ? \Illuminate\Support\Carbon::parse($resep->tanggal_resep)->format('d/m/Y')
                            : '-' }}

                        <br>

                        Dokter:
                        {{ $resep->pemeriksaan?->dokter?->name ?? 'Tidak tersedia' }}

                    </div>

                </div>

                <span class="status {{ $statusClass }}">
                    {{ ucfirst($statusKey) }}
                </span>

            </div>


            <div class="medicine-heading">
                Rincian Obat
                ({{ $resep->details->count() }} jenis)
            </div>


            @forelse ($resep->details as $detail)

                <div class="medicine">

                    <div class="medicine-name">
                        {{ $detail->obat?->nama_obat ?? 'Data obat tidak tersedia' }}
                    </div>

                    <div class="medicine-info">

                        <strong>Dosis:</strong>
                        {{ $detail->dosis ?: '-' }}

                        <br>

                        <strong>Frekuensi:</strong>
                        {{ $detail->frekuensi ?: '-' }}

                        <br>

                        <strong>Aturan pakai:</strong>
                        {{ $detail->aturan_pakai ?: '-' }}

                        <br>

                        <strong>Jumlah:</strong>
                        {{ $detail->jumlah }}
                        {{ $detail->satuan }}

                        @if ($detail->catatan)
                            <br>
                            <strong>Catatan:</strong>
                            {{ $detail->catatan }}
                        @endif

                    </div>

                </div>

            @empty

                <p class="note">
                    Belum ada rincian obat pada resep ini.
                </p>

            @endforelse


            @if ($resep->catatan)

                <div class="note">
                    <strong>Catatan resep:</strong>
                    {{ $resep->catatan }}
                </div>

            @endif

        </article>


    @empty

        <div class="empty">

            <h3>Belum Ada Resep</h3>

            <p>
                Resep akan muncul setelah dokter menerbitkan
                resep dari pemeriksaan Anda.
            </p>

        </div>

    @endforelse


    @if ($reseps->hasPages())

        <div class="pagination">
            {{ $reseps->links() }}
        </div>

    @endif

</main>


<footer class="footer">
    © {{ date('Y') }} RS ANDALUCIA · Portal Layanan Pasien
</footer>

</body>
</html>
