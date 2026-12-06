
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pasien | RS ANDALUCIA</title>

    <style>
        :root {
            --navy: #173b60;
            --navy-dark: #102b47;
            --gold: #d6ad50;
            --bg: #f5f6f3;
            --white: #fff;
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
            color: white;
            border-bottom: 3px solid var(--gold);
        }

        .topbar-inner {
            max-width: 1200px;
            margin: auto;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            margin: 32px auto 65px;
            padding: 0 24px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid #dce3e9;
            background: white;
            color: var(--navy);
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 25px;
            transition: .2s;
        }

        .back-link:hover {
            color: white;
            background: var(--navy);
        }

        .eyebrow {
            color: #a58439;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.7px;
            margin-bottom: 9px;
        }

        h1 {
            font-size: 28px;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .patient-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 25px 28px;
            background: var(--navy);
            color: white;
            border-left: 5px solid var(--gold);
            border-radius: 5px;
            margin-bottom: 24px;
        }

        .patient-name {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .patient-meta {
            font-size: 12px;
            color: #d2dfeb;
            line-height: 1.8;
        }

        .rm-label {
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 1.3px;
            margin-bottom: 7px;
        }

        .rm-number {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: .6px;
        }

        .success-message {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid #cfe5d4;
            border-left: 4px solid #398653;
            border-radius: 5px;
            background: #f0f8f1;
            color: #28633a;
            font-size: 12px;
            line-height: 1.6;
        }

        .action-row {
            display: flex;
            justify-content: flex-end;
            margin: 0 0 20px;
        }

        .start-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border: 1px solid var(--navy);
            border-radius: 4px;
            background: var(--navy);
            color: white;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .start-button:hover {
            background: var(--navy-dark);
            border-color: var(--navy-dark);
        }

        .section {
            background: white;
            border: 1px solid var(--line);
            border-radius: 5px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .section-heading {
            padding: 18px 22px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-heading h2 {
            font-size: 14px;
            color: var(--navy);
        }

        .section-content {
            padding: 23px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 60px;
            row-gap: 22px;
        }

        .field-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .field-value {
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .history-item {
            position: relative;
            margin-left: 8px;
            padding: 0 0 26px 24px;
            border-left: 2px solid #e3e9ed;
        }

        .history-item:last-child {
            padding-bottom: 0;
            border-left-color: transparent;
        }

        .history-item::before {
            content: "";
            position: absolute;
            left: -6px;
            top: 0;
            width: 10px;
            height: 10px;
            background: var(--gold);
            border: 2px solid white;
            border-radius: 50%;
            box-shadow: 0 0 0 1px var(--gold);
        }

        .history-date {
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .history-doctor {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 13px;
        }

        .history-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .history-field {
            padding: 12px;
            background: #f7f8f6;
            border-left: 2px solid #dce3e9;
        }

        .history-field small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 7px;
        }

        .history-field strong {
            font-size: 12px;
            color: var(--text);
            line-height: 1.5;
            font-weight: 600;
        }

        .note {
            margin-top: 13px;
            padding: 12px 14px;
            background: #f8f8f4;
            border-left: 2px solid var(--gold);
            font-size: 12px;
            line-height: 1.7;
        }

        .prescription {
            margin-top: 13px;
            padding: 13px 14px;
            border: 1px solid var(--line);
            border-radius: 4px;
            background: #fbfcfd;
            color: #52677a;
            font-size: 11px;
            line-height: 1.6;
        }

        .prescription-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .prescription-info {
            min-width: 0;
        }

        .prescription-status {
            display: inline-block;
            margin-top: 5px;
            padding: 5px 9px;
            border-radius: 20px;
            background: #edf2f6;
            color: var(--navy);
            font-size: 10px;
            font-weight: 700;
        }

        .prescription-status.pending {
            background: #fff6df;
            color: #8a671d;
        }

        .prescription-status.completed {
            background: #edf7f0;
            color: #27734e;
        }

        .prescription-status.cancelled {
            background: #fff0f0;
            color: #a43d3d;
        }

        .prescription-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border: 1px solid var(--navy);
            border-radius: 4px;
            background: var(--navy);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .prescription-button:hover {
            background: var(--navy-dark);
            border-color: var(--navy-dark);
        }

        .prescription-muted {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .error-message {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid #efcccc;
            border-left: 4px solid #a43d3d;
            border-radius: 5px;
            background: #fff0f0;
            color: #963838;
            font-size: 12px;
            line-height: 1.6;
        }

        .empty {
            padding: 28px 10px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
            line-height: 1.8;
        }

        .footer {
            max-width: 1200px;
            margin: auto;
            padding: 18px 24px;
            border-top: 1px solid var(--line);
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
                padding: 0 15px;
                margin-top: 22px;
            }

            .patient-banner {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .profile-grid,
            .history-details {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .section-content {
                padding: 18px;
            }

            .prescription-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .prescription-button {
                width: 100%;
            }

            .action-row {
                justify-content: stretch;
            }

            .start-button {
                width: 100%;
            }

            h1 {
                font-size: 24px;
            }

            .footer {
                padding: 15px;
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

    <a href="{{ route('dokter.pasien.index') }}" class="back-link">
        ← Kembali ke Daftar Pasien
    </a>

    <div class="eyebrow">PELAYANAN MEDIS</div>

    <h1>Detail Pasien</h1>

    <p class="subtitle">
        Informasi identitas dan riwayat pelayanan medis pasien.
    </p>


    {{-- IDENTITAS UTAMA --}}

    <section class="patient-banner">

        <div>
            <div class="patient-name">
                {{ $pasien->user?->name ?? 'Nama tidak tersedia' }}
            </div>

            <div class="patient-meta">
                {{ $pasien->jenis_kelamin ?? '-' }}
                &nbsp; | &nbsp;
                {{ $pasien->tanggal_lahir?->format('d-m-Y') ?? '-' }}
            </div>
        </div>

        <div>
            <div class="rm-label">NOMOR REKAM MEDIS</div>

            <div class="rm-number">
                {{ $pasien->nomor_rm }}
            </div>
        </div>

    </section>

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="success-message" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- AKSI PEMERIKSAAN --}}
    <div class="action-row">
        <a
            href="{{ route('dokter.pasien.pemeriksaan.create', $pasien->id) }}"
            class="start-button"
        >
            + Mulai Pemeriksaan
        </a>
    </div>


    {{-- INFORMASI PASIEN --}}

    <section class="section">

        <div class="section-heading">
            <h2>Informasi Pasien</h2>
        </div>

        <div class="section-content">

            <div class="profile-grid">

                <div>
                    <div class="field-label">Nama Lengkap</div>
                    <div class="field-value">
                        {{ $pasien->user?->name ?? '-' }}
                    </div>
                </div>

                <div>
                    <div class="field-label">Email</div>
                    <div class="field-value">
                        {{ $pasien->user?->email ?? '-' }}
                    </div>
                </div>

                <div>
                    <div class="field-label">Tanggal Lahir</div>
                    <div class="field-value">
                        {{ $pasien->tanggal_lahir?->format('d F Y') ?? '-' }}
                    </div>
                </div>

                <div>
                    <div class="field-label">Jenis Kelamin</div>
                    <div class="field-value">
                        {{ $pasien->jenis_kelamin ?? '-' }}
                    </div>
                </div>

                <div>
                    <div class="field-label">Nomor Telepon</div>
                    <div class="field-value">
                        {{ $pasien->no_telepon ?? '-' }}
                    </div>
                </div>

                <div>
                    <div class="field-label">Alamat</div>
                    <div class="field-value">
                        {{ $pasien->alamat ?? '-' }}
                    </div>
                </div>

            </div>

        </div>

    </section>


    {{-- RIWAYAT PEMERIKSAAN --}}

    <section class="section">

        <div class="section-heading">
            <h2>Riwayat Pemeriksaan</h2>
        </div>

        <div class="section-content">

            @forelse($pemeriksaans as $pemeriksaan)

                <div class="history-item">

                    <div class="history-date">
                        {{ $pemeriksaan->tanggal_pemeriksaan?->format('d F Y, H:i') ?? '-' }}
                    </div>

                    <div class="history-doctor">
                        Dokter pemeriksa:
                        {{ $pemeriksaan->dokter?->name ?? '-' }}
                    </div>

                    <div class="history-details">

                        <div class="history-field">
                            <small>Keluhan</small>
                            <strong>
                                {{ $pemeriksaan->keluhan ?: '-' }}
                            </strong>
                        </div>

                        <div class="history-field">
                            <small>Diagnosis</small>
                            <strong>
                                {{ $pemeriksaan->diagnosis ?: '-' }}
                            </strong>
                        </div>

                        <div class="history-field">
                            <small>Tekanan Darah</small>
                            <strong>
                                {{ $pemeriksaan->tekanan_darah ?: '-' }}
                            </strong>
                        </div>

                        <div class="history-field">
                            <small>Suhu Tubuh</small>
                            <strong>
                                {{ $pemeriksaan->suhu_tubuh ?? '-' }} °C
                            </strong>
                        </div>

                        <div class="history-field">
                            <small>Berat Badan</small>
                            <strong>
                                {{ $pemeriksaan->berat_badan ?? '-' }} kg
                            </strong>
                        </div>

                        <div class="history-field">
                            <small>Tinggi Badan</small>
                            <strong>
                                {{ $pemeriksaan->tinggi_badan ?? '-' }} cm
                            </strong>
                        </div>

                    </div>

                    @if($pemeriksaan->catatan_dokter)
                        <div class="note">
                            <strong>Catatan Dokter</strong>
                            <p style="margin-top:6px">
                                {{ $pemeriksaan->catatan_dokter }}
                            </p>
                        </div>
                    @endif

                    <div class="prescription">
                        <div class="prescription-top">
                            <div class="prescription-info">
                                <strong>Resep pemeriksaan</strong>

                                @if($pemeriksaan->resep)
                                    <div>
                                        Nomor resep:
                                        <strong>{{ $pemeriksaan->resep->nomor_resep }}</strong>
                                    </div>

                                    @php
                                        $statusResep = strtolower((string) $pemeriksaan->resep->status);

                                        $kelasStatus = match ($statusResep) {
                                            'menunggu' => 'pending',
                                            'selesai', 'diserahkan', 'diproses' => 'completed',
                                            'dibatalkan', 'ditolak' => 'cancelled',
                                            default => '',
                                        };
                                    @endphp

                                    <span class="prescription-status {{ $kelasStatus }}">
                                        Status: {{ ucfirst($pemeriksaan->resep->status) }}
                                    </span>
                                @else
                                    <div class="prescription-muted">
                                        Belum ada resep untuk pemeriksaan ini.
                                    </div>
                                @endif
                            </div>

                            @if(!$pemeriksaan->resep && (int) $pemeriksaan->dokter_id === (int) auth()->id())
                                <a
                                    href="{{ route('dokter.resep.create', $pemeriksaan->id) }}"
                                    class="prescription-button"
                                >
                                    + Buat Resep
                                </a>
                            @elseif(!$pemeriksaan->resep)
                                <span class="prescription-muted">
                                    Resep hanya dapat dibuat oleh dokter pemeriksa.
                                </span>
                            @endif
                        </div>
                    </div>

                </div>

            @empty

                <div class="empty">
                    <strong>Belum ada riwayat pemeriksaan.</strong>
                    <br>
                    Data pemeriksaan pasien akan ditampilkan di bagian ini
                    setelah dokter melakukan pemeriksaan.
                </div>

            @endforelse

        </div>

    </section>

</main>

<footer class="footer">
    <span>© {{ date('Y') }} RS ANDALUCIA</span>
    <span>Medical Information System</span>
</footer>

</body>
</html>
