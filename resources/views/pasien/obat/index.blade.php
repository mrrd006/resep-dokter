
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Obat | RS ANDALUCIA</title>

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

        .medicine-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 21px;
            margin-bottom: 14px;
        }

        .medicine-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }

        .medicine-name {
            color: var(--navy);
            font-size: 14px;
            font-weight: bold;
        }

        .medicine-meta {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.7;
        }

        .medicine-badge {
            background: #EEF4FA;
            color: var(--navy);
            padding: 7px 10px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: bold;
            white-space: nowrap;
        }

        .medicine-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            padding-top: 17px;
        }

        .detail-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
        }

        .detail-value {
            color: #26364A;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 6px;
            white-space: pre-line;
        }

        .medicine-note {
            background: #F7F9FC;
            border: 1px solid var(--border);
            padding: 13px;
            border-radius: 7px;
            margin-top: 15px;
            font-size: 10px;
            line-height: 1.7;
            color: #64748B;
        }

        .prescription-status {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 9px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-menunggu,
        .status-diproses {
            background: #FFF5DC;
            color: #936B17;
        }

        .status-diserahkan,
        .status-selesai {
            background: #E8F6ED;
            color: #24734E;
        }

        .status-ditolak,
        .status-dibatalkan {
            background: #FCEEEE;
            color: #A33B3B;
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

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 9px;
            padding: 30px 10px;
        }

        .pagination {
            margin-top: 20px;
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

            .medicine-header {
                flex-direction: column;
            }

            .medicine-details {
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

            <a href="{{ route('pasien.obat.index') }}" class="active">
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
        / Informasi Obat
    </div>


    <div class="page-heading">

        <div>
            <div class="eyebrow">INFORMASI PENGGUNAAN OBAT</div>

            <h1>Informasi Obat</h1>

            <p class="description">
                Lihat daftar obat yang pernah diresepkan dokter,
                dosis, frekuensi, dan aturan pemakaiannya.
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


    @php
        $adaObat = false;
    @endphp


    @forelse ($reseps as $resep)

        @foreach ($resep->details as $detail)

            @php
                $adaObat = true;

                $status = strtolower($resep->status ?? 'menunggu');

                $statusClass = in_array($status, [
                    'menunggu',
                    'diproses',
                    'diserahkan',
                    'selesai',
                    'ditolak',
                    'dibatalkan'
                ]) ? $status : 'menunggu';
            @endphp


            <article class="medicine-card">

                <div class="medicine-header">

                    <div>

                        <div class="medicine-name">
                            {{ $detail->obat?->nama_obat ?? 'Data obat tidak tersedia' }}
                        </div>

                        <div class="medicine-meta">

                            Nomor resep:
                            {{ $resep->nomor_resep ?? '-' }}

                            <br>

                            Tanggal resep:
                            {{ $resep->tanggal_resep
                                ? \Illuminate\Support\Carbon::parse($resep->tanggal_resep)->format('d/m/Y')
                                : '-' }}

                        </div>

                    </div>

                    <span class="medicine-badge">
                        OBAT RESEP
                    </span>

                </div>


                <div class="medicine-details">

                    <div>
                        <div class="detail-label">Dosis</div>

                        <div class="detail-value">
                            {{ $detail->dosis ?: '-' }}
                        </div>
                    </div>


                    <div>
                        <div class="detail-label">Frekuensi</div>

                        <div class="detail-value">
                            {{ $detail->frekuensi ?: '-' }}
                        </div>
                    </div>


                    <div>
                        <div class="detail-label">Aturan Pemakaian</div>

                        <div class="detail-value">
                            {{ $detail->aturan_pakai ?: '-' }}
                        </div>
                    </div>


                    <div>
                        <div class="detail-label">Jumlah dalam Resep</div>

                        <div class="detail-value">
                            {{ $detail->jumlah }}
                            {{ $detail->satuan }}
                        </div>
                    </div>


                    @if ($detail->catatan)

                        <div>
                            <div class="detail-label">Catatan Obat</div>

                            <div class="detail-value">
                                {{ $detail->catatan }}
                            </div>
                        </div>

                    @endif

                </div>


                @if ($detail->catatan)

                    <div class="medicine-note">
                        <strong>Catatan:</strong>
                        {{ $detail->catatan }}
                    </div>

                @endif


                <span class="prescription-status status-{{ $statusClass }}">
                    Status resep: {{ ucfirst($status) }}
                </span>

            </article>


        @endforeach

    @empty

        <div class="empty">
            <h3>Belum Ada Informasi Obat</h3>

            <p>
                Informasi obat akan muncul setelah dokter
                menerbitkan resep untuk Anda.
            </p>
        </div>

    @endforelse


    @if ($reseps->isNotEmpty() && !$adaObat)

        <div class="empty">
            <h3>Belum Ada Rincian Obat</h3>

            <p>
                Resep Anda belum memiliki rincian obat
                yang dapat ditampilkan.
            </p>
        </div>

    @endif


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
