
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengobatan | RS ANDALUCIA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #173B63;
            --gold: #D6AD42;
            --muted: #78889A;
            --border: #E5EBF1;
            --background: #F4F7FB;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: #26364A;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1150px;
            min-height: 75px;
            margin: auto;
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
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: var(--gold);
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: var(--navy);
            font-size: 27px;
            font-weight: bold;
        }

        .brand-name {
            color: var(--navy);
            font-size: 14px;
            font-weight: bold;
        }

        .brand-sub {
            color: var(--muted);
            font-size: 9px;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-links a {
            color: #718096;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active {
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
            color: #AD8426;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        h1 {
            color: var(--navy);
            font-size: 26px;
        }

        .description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin-top: 8px;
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
            color: var(--navy);
            font-size: 21px;
            font-weight: bold;
            margin-top: 7px;
        }

        .history-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 22px;
            margin-bottom: 15px;
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .history-title {
            color: var(--navy);
            font-size: 13px;
            font-weight: bold;
        }

        .history-meta {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.8;
        }

        .status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 5px;
            background: #E8F6ED;
            color: #24734E;
            font-size: 9px;
            font-weight: bold;
            white-space: nowrap;
        }

        .section-title {
            font-size: 11px;
            color: var(--navy);
            font-weight: bold;
            margin: 19px 0 13px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .detail-label {
            font-size: 10px;
            color: var(--muted);
            font-weight: 600;
        }

        .detail-value {
            font-size: 11px;
            color: #26364A;
            line-height: 1.8;
            margin-top: 6px;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .note {
            background: #F7F9FC;
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 13px;
            margin-top: 17px;
            font-size: 10px;
            color: #64748B;
            line-height: 1.7;
        }

        .prescription-link {
            display: inline-block;
            margin-top: 15px;
            color: var(--navy);
            font-size: 10px;
            font-weight: bold;
            text-decoration: none;
        }

        .prescription-link:hover {
            text-decoration: underline;
        }

        .empty {
            background: white;
            border: 1px dashed #CBD5E1;
            border-radius: 11px;
            padding: 45px 20px;
            text-align: center;
        }

        .empty h3 {
            color: var(--navy);
            font-size: 14px;
        }

        .empty p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            margin-top: 9px;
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

            .history-header {
                flex-direction: column;
            }

            .details-grid {
                grid-template-columns: 1fr;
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

            <a href="{{ route('pasien.resep.index') }}">
                Resep Saya
            </a>

            <a href="{{ route('pasien.obat.index') }}">
                Informasi Obat
            </a>

            <a href="{{ route('pasien.riwayat.index') }}" class="active">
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
        / Riwayat Pengobatan
    </div>


    <div class="page-heading">

        <div>
            <div class="eyebrow">REKAM MEDIS PASIEN</div>

            <h1>Riwayat Pengobatan</h1>

            <p class="description">
                Lihat catatan pemeriksaan, keluhan, diagnosis,
                dan informasi pelayanan kesehatan Anda.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-button">
            ← Kembali ke Dashboard
        </a>

    </div>


    <div class="summary">

        <div class="summary-card">
            <div class="summary-label">Total Pemeriksaan</div>

            <div class="summary-value">
                {{ $pemeriksaans->total() }}
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Nomor Rekam Medis</div>

            <div class="summary-value" style="font-size:14px">
                {{ $pasien->nomor_rm }}
            </div>
        </div>

    </div>


    @forelse ($pemeriksaans as $pemeriksaan)

        <article class="history-card">

            <div class="history-header">

                <div>

                    <div class="history-title">
                        Pemeriksaan Pasien
                    </div>

                    <div class="history-meta">

                        Tanggal:
                        {{ $pemeriksaan->tanggal_pemeriksaan
                            ? \Illuminate\Support\Carbon::parse($pemeriksaan->tanggal_pemeriksaan)->format('d/m/Y H:i')
                            : '-' }}

                        <br>

                        Dokter:
                        {{ $pemeriksaan->dokter?->name ?? 'Tidak tersedia' }}

                    </div>

                </div>

                <span class="status">
                    Pemeriksaan Tercatat
                </span>

            </div>


            <div class="section-title">
                Hasil Pemeriksaan
            </div>


            <div class="details-grid">

                <div>
                    <div class="detail-label">Keluhan Pasien</div>

                    <div class="detail-value">
                        {{ $pemeriksaan->keluhan ?: '-' }}
                    </div>
                </div>


                <div>
                    <div class="detail-label">Diagnosis</div>

                    <div class="detail-value">
                        {{ $pemeriksaan->diagnosis ?: 'Belum dicatat' }}
                    </div>
                </div>


                <div>
                    <div class="detail-label">Tekanan Darah</div>

                    <div class="detail-value">
                        {{ $pemeriksaan->tekanan_darah ?: '-' }}
                    </div>
                </div>


                <div>
                    <div class="detail-label">Suhu Tubuh</div>

                    <div class="detail-value">
                        {{ $pemeriksaan->suhu_tubuh !== null
                            ? $pemeriksaan->suhu_tubuh . ' °C'
                            : '-' }}
                    </div>
                </div>


                <div>
                    <div class="detail-label">Berat Badan</div>

                    <div class="detail-value">
                        {{ $pemeriksaan->berat_badan !== null
                            ? $pemeriksaan->berat_badan . ' kg'
                            : '-' }}
                    </div>
                </div>


                <div>
                    <div class="detail-label">Tinggi Badan</div>

                    <div class="detail-value">
                        {{ $pemeriksaan->tinggi_badan !== null
                            ? $pemeriksaan->tinggi_badan . ' cm'
                            : '-' }}
                    </div>
                </div>

            </div>


            @if ($pemeriksaan->catatan_dokter)

                <div class="note">

                    <strong>Catatan Dokter</strong>

                    <br>

                    {{ $pemeriksaan->catatan_dokter }}

                </div>

            @endif


            @if ($pemeriksaan->resep)

                <a href="{{ route('pasien.resep.index') }}"
                   class="prescription-link">

                    Lihat Resep Terkait →
                    {{ $pemeriksaan->resep->nomor_resep }}

                </a>

            @endif

        </article>


    @empty

        <div class="empty">

            <h3>Belum Ada Riwayat Pemeriksaan</h3>

            <p>
                Riwayat pemeriksaan akan ditampilkan setelah
                dokter melakukan dan menyimpan pemeriksaan Anda.
            </p>

        </div>

    @endforelse


    @if ($pemeriksaans->hasPages())

        <div class="pagination">
            {{ $pemeriksaans->links() }}
        </div>

    @endif

</main>


<footer class="footer">
    © {{ date('Y') }} RS ANDALUCIA · Portal Layanan Pasien
</footer>

</body>
</html>
