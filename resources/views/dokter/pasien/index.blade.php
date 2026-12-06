
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pasien | RS ANDALUCIA</title>

    <style>
        :root {
            --navy: #173b60;
            --navy-dark: #102b47;
            --gold: #d6ad50;
            --bg: #f5f6f3;
            --white: #ffffff;
            --text: #26394d;
            --muted: #82909d;
            --line: #e8ecef;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .topbar {
            background: var(--navy);
            border-bottom: 3px solid var(--gold);
            color: white;
        }

        .topbar-inner {
            max-width: 1200px;
            margin: auto;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: .7px;
        }

        .brand small {
            display: block;
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 1.5px;
            margin-top: 5px;
        }

        .doctor-info {
            font-size: 12px;
            color: #e3eaf1;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto 70px;
            padding: 0 24px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--navy);
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 27px;
            padding: 10px 15px;
            border: 1px solid #dce3e9;
            background: white;
            border-radius: 5px;
            transition: .2s;
        }

        .back-link:hover {
            background: var(--navy);
            color: white;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .eyebrow {
            color: #a58439;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.7px;
            margin-bottom: 9px;
        }

        h1 {
            color: var(--navy);
            font-size: 29px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .section {
            background: white;
            border: 1px solid var(--line);
            border-radius: 7px;
            overflow: hidden;
        }

        .section-heading {
            padding: 19px 22px;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .section-heading h2 {
            font-size: 15px;
            color: var(--navy);
        }

        .total {
            font-size: 11px;
            color: var(--muted);
        }

        .search-area {
            padding: 17px 22px;
            border-bottom: 1px solid var(--line);
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            height: 43px;
            border: 1px solid #dce3e9;
            border-radius: 4px;
            padding: 0 13px;
            font-size: 12px;
            outline: none;
        }

        .search-form input:focus {
            border-color: var(--navy);
        }

        .button {
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            background: var(--navy);
            color: white;
            border-radius: 4px;
            padding: 0 19px;
            height: 43px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .button:hover {
            background: var(--navy-dark);
        }

        .reset {
            color: #647486;
            border: 1px solid var(--line);
            background: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        thead {
            background: #f7f8f6;
        }

        th {
            text-align: left;
            color: #758393;
            font-size: 10px;
            letter-spacing: .8px;
            padding: 15px 17px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 17px;
            border-bottom: 1px solid var(--line);
            font-size: 12px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafbf9;
        }

        .number {
            color: #9aa5ae;
            width: 55px;
        }

        .patient-name {
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .patient-rm {
            color: #8995a0;
            font-size: 11px;
        }

        .detail-link {
            display: inline-block;
            color: var(--navy);
            border: 1px solid #cdd8e2;
            border-radius: 4px;
            padding: 8px 15px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .detail-link:hover {
            background: var(--navy);
            color: white;
        }

        .empty {
            padding: 45px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination {
            padding: 16px 22px;
            border-top: 1px solid var(--line);
        }

        .footer {
            max-width: 1200px;
            margin: auto;
            border-top: 1px solid var(--line);
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            color: #98a2aa;
            font-size: 10px;
        }

        @media(max-width: 650px) {
            .topbar-inner {
                padding: 15px;
            }

            .doctor-info {
                font-size: 10px;
            }

            .container {
                margin-top: 22px;
                padding: 0 15px;
            }

            h1 {
                font-size: 24px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-form {
                flex-wrap: wrap;
            }

            .search-form input {
                flex-basis: 100%;
            }

            .search-form .button {
                flex: 1;
            }

            .footer {
                padding: 16px;
                flex-direction: column;
                gap: 7px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="topbar-inner">
        <div class="brand">
            RS ANDALUCIA
            <small>MEDICAL INFORMATION SYSTEM</small>
        </div>

        <div class="doctor-info">
            Dokter: {{ auth()->user()->name }}
        </div>
    </div>
</header>

<main class="container">

    <a href="{{ route('dokter.dashboard') }}" class="back-link">
        ← Kembali ke Dashboard
    </a>

    <div class="page-heading">
        <div class="eyebrow">PELAYANAN MEDIS</div>
        <h1>Daftar Pasien</h1>
        <p class="subtitle">
            Cari dan lihat informasi pasien yang terdaftar di RS ANDALUCIA.
        </p>
    </div>

    <section class="section">

        <div class="section-heading">
            <h2>Data Pasien Terdaftar</h2>

            <div class="total">
                Menampilkan {{ $pasiens->count() }}
                dari {{ $pasiens->total() }} pasien
            </div>
        </div>

        <div class="search-area">
            <form action="{{ route('dokter.pasien.index') }}"
                  method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Masukkan nama, email, atau nomor rekam medis..."
                >

                <button type="submit" class="button">
                    Cari
                </button>

                @if($search)
                    <a href="{{ route('dokter.pasien.index') }}"
                       class="button reset">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>IDENTITAS PASIEN</th>
                        <th>TANGGAL LAHIR</th>
                        <th>JENIS KELAMIN</th>
                        <th>NO. TELEPON</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pasiens as $index => $pasien)

                        <tr>
                            <td class="number">
                                {{ $pasiens->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="patient-name">
                                    {{ $pasien->user?->name ?? '-' }}
                                </div>

                                <div class="patient-rm">
                                    {{ $pasien->nomor_rm }}
                                </div>
                            </td>

                            <td>
                                {{ $pasien->tanggal_lahir?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>
                                {{ $pasien->jenis_kelamin ?? '-' }}
                            </td>

                            <td>
                                {{ $pasien->no_telepon ?? '-' }}
                            </td>

                            <td>
                                <a href="{{ route('dokter.pasien.show', $pasien->id) }}"
                                   class="detail-link">
                                    Lihat Detail →
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <strong>Data pasien tidak ditemukan.</strong>
                                    <p style="margin-top:8px">
                                        Periksa kembali nama atau nomor rekam medis.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if($pasiens->hasPages())
            <div class="pagination">
                {{ $pasiens->links() }}
            </div>
        @endif

    </section>

</main>

<footer class="footer">
    <span>© {{ date('Y') }} RS ANDALUCIA</span>
    <span>Medical Information System</span>
</footer>

</body>
</html>
