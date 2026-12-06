<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Buat Resep | RS ANDALUCIA</title>

    <style>
        :root {
            --navy: #173b60;
            --navy-dark: #102b47;
            --gold: #d6ad50;
            --background: #f4f6f8;
            --surface: #ffffff;
            --text: #27394b;
            --muted: #84909c;
            --line: #e4e9ee;
            --success: #27734e;
            --success-bg: #edf7f0;
            --warning: #8a671d;
            --warning-bg: #fff8e8;
            --danger: #a43d3d;
            --danger-bg: #fff0f0;
            --shadow: 0 8px 24px rgba(24, 48, 72, .045);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }

        button, input, select, textarea {
            font: inherit;
        }

        .site-header {
            background: var(--navy);
            border-bottom: 3px solid var(--gold);
            color: #fff;
        }

        .header-inner {
            width: min(1160px, 100%);
            margin: 0 auto;
            padding: 17px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-caption {
            display: block;
            margin-top: 5px;
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 1.4px;
        }

        .doctor-chip {
            text-align: right;
            font-size: 12px;
            line-height: 1.5;
        }

        .doctor-chip span {
            display: block;
            color: #c5d2df;
            font-size: 10px;
        }

        .page-container {
            width: min(1160px, 100%);
            margin: 30px auto 50px;
            padding: 0 22px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            padding: 10px 14px;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: var(--surface);
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .back-link:hover {
            background: #edf2f7;
            border-color: #cbd7e1;
        }

        .page-eyebrow {
            margin-bottom: 8px;
            color: #9b7934;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
        }

        .page-title {
            color: var(--navy);
            font-size: clamp(24px, 3vw, 30px);
            line-height: 1.2;
        }

        .page-subtitle {
            max-width: 700px;
            margin-top: 9px;
            margin-bottom: 24px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .patient-card {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
            padding: 22px 24px;
            border-left: 5px solid var(--gold);
            border-radius: 7px;
            background: var(--navy);
            color: #fff;
            box-shadow: var(--shadow);
        }

        .patient-label {
            margin-bottom: 8px;
            color: #c5d2df;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
        }

        .patient-value {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .patient-rm {
            color: var(--gold);
            font-size: 17px;
            font-weight: 800;
        }

        .section-card {
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 17px 21px;
            border-bottom: 1px solid var(--line);
        }

        .section-heading {
            color: var(--navy);
            font-size: 14px;
            font-weight: 800;
        }

        .section-kicker {
            color: #a1813b;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-align: right;
        }

        .section-body {
            padding: 22px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px 24px;
        }

        .summary-label {
            display: block;
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .summary-value {
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .diagnosis-box {
            margin-top: 20px;
            padding: 15px 17px;
            border-left: 3px solid var(--gold);
            border-radius: 5px;
            background: #f3f6f8;
        }

        .diagnosis-box .summary-value {
            color: var(--navy);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field-label {
            display: block;
            margin-bottom: 8px;
            color: #45586b;
            font-size: 12px;
            font-weight: 700;
        }

        .required {
            color: var(--danger);
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 43px;
            padding: 11px 12px;
            border: 1px solid #dce3e9;
            border-radius: 5px;
            outline: none;
            background: #fff;
            color: var(--text);
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(23, 59, 96, .08);
        }

        .form-control[readonly] {
            background: #f5f7f9;
            color: #687887;
        }

        textarea.form-control {
            min-height: 88px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-hint {
            margin-top: 7px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .field-error {
            margin-top: 7px;
            color: var(--danger);
            font-size: 11px;
            line-height: 1.5;
        }

        .alert {
            margin-bottom: 18px;
            padding: 14px 16px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-error {
            border-color: #f0cccc;
            background: var(--danger-bg);
            color: var(--danger);
        }

        .alert-warning {
            border-color: #f1e0b7;
            background: var(--warning-bg);
            color: var(--warning);
        }

        .alert ul {
            margin: 7px 0 0 18px;
        }

        .medicine-item {
            margin-bottom: 16px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: #fff;
        }

        .medicine-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--line);
            background: #f6f8fa;
        }

        .medicine-title {
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .medicine-body {
            padding: 19px;
        }

        .stock-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 10px;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 5px;
            background: #f7f9fb;
        }

        .stock-panel.stock-tersedia {
            border-color: #cfe6d6;
            background: var(--success-bg);
        }

        .stock-panel.stock-menipis {
            border-color: #f0dfb4;
            background: var(--warning-bg);
        }

        .stock-panel.stock-kosong {
            border-color: #efcccc;
            background: var(--danger-bg);
        }

        .stock-info {
            min-width: 0;
        }

        .stock-label {
            display: block;
            margin-bottom: 4px;
            color: #687887;
            font-size: 10px;
        }

        .stock-amount {
            color: var(--navy);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .stock-description {
            margin-top: 5px;
            color: #647587;
            font-size: 10px;
            line-height: 1.5;
        }

        .stock-badge {
            flex: 0 0 auto;
            padding: 6px 9px;
            border-radius: 20px;
            background: #e9edf1;
            color: #657483;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .3px;
            text-align: center;
        }

        .stock-tersedia .stock-badge {
            background: #d9eee0;
            color: var(--success);
        }

        .stock-menipis .stock-badge {
            background: #f7e9c5;
            color: var(--warning);
        }

        .stock-kosong .stock-badge {
            background: #f5dada;
            color: var(--danger);
        }

        .quantity-warning {
            display: none;
            margin-top: 8px;
            padding: 10px 12px;
            border: 1px solid #f0dfb4;
            border-radius: 5px;
            background: var(--warning-bg);
            color: var(--warning);
            font-size: 11px;
            line-height: 1.55;
        }

        .quantity-warning.is-visible {
            display: block;
        }

        .remove-button {
            padding: 8px 11px;
            border: 1px solid #f0d4d4;
            border-radius: 4px;
            background: #fff0f0;
            color: var(--danger);
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .remove-button:hover:not(:disabled) {
            background: #ffe3e3;
        }

        .remove-button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .add-button {
            padding: 11px 15px;
            border: 1px solid #d6e0e9;
            border-radius: 5px;
            background: #edf3f8;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .add-button:hover:not(:disabled) {
            background: #e0eaf2;
        }

        .add-button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .stock-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 9px 15px;
            margin-bottom: 16px;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #657483;
            font-size: 10px;
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .legend-dot.green { background: #269568; }
        .legend-dot.yellow { background: #d6ad50; }
        .legend-dot.red { background: #c94d4d; }

        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 19px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: #fff;
            box-shadow: var(--shadow);
        }

        .action-note {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .action-buttons {
            display: flex;
            gap: 9px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 41px;
            padding: 11px 17px;
            border: 0;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s, opacity .2s;
        }

        .button-secondary {
            background: #edf0f3;
            color: #5e6d7b;
        }

        .button-secondary:hover {
            background: #e1e6eb;
        }

        .button-primary {
            background: var(--navy);
            color: #fff;
        }

        .button-primary:hover:not(:disabled) {
            background: var(--navy-dark);
        }

        .button-primary:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .site-footer {
            padding: 24px 12px;
            color: #98a2aa;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 720px) {
            .header-inner {
                padding: 15px 17px;
            }

            .page-container {
                margin-top: 22px;
                padding: 0 14px;
            }

            .patient-card {
                grid-template-columns: 1fr;
                gap: 17px;
                padding: 19px;
            }

            .summary-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .section-body {
                padding: 17px;
            }

            .section-header {
                padding: 15px 17px;
            }

            .medicine-body {
                padding: 15px;
            }

            .stock-panel {
                align-items: flex-start;
            }

            .action-bar {
                align-items: stretch;
                flex-direction: column;
            }

            .action-buttons {
                flex-direction: column-reverse;
            }

            .action-buttons .button {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .doctor-chip {
                max-width: 130px;
                font-size: 10px;
            }

            .brand-name {
                font-size: 16px;
            }

            .stock-panel {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@php
    $pasien = $pemeriksaan->pasien;
    $userPasien = $pasien?->user;

    $oldItems = old('items', [[]]);

    if (!is_array($oldItems) || count($oldItems) === 0) {
        $oldItems = [[]];
    }

    $numericKeys = array_map('intval', array_keys($oldItems));
    $nextItemIndex = empty($numericKeys) ? 0 : max($numericKeys) + 1;
@endphp

<header class="site-header">
    <div class="header-inner">
        <div>
            <div class="brand-name">RS ANDALUCIA</div>
            <span class="brand-caption">MEDICAL INFORMATION SYSTEM</span>
        </div>

        <div class="doctor-chip">
            {{ auth()->user()->name }}
            <span>Dokter pemeriksa</span>
        </div>
    </div>
</header>

<main class="page-container">

    <a
        href="{{ route('dokter.pasien.show', $pemeriksaan->pasien_id) }}"
        class="back-link"
    >
        <span aria-hidden="true">←</span>
        Kembali ke detail pasien
    </a>

    <div class="page-eyebrow">PELAYANAN MEDIS / FARMASI</div>
    <h1 class="page-title">Pembuatan Resep</h1>
    <p class="page-subtitle">
        Buat resep berdasarkan hasil pemeriksaan pasien. Periksa kembali
        pemilihan obat, dosis, frekuensi, jumlah, dan aturan penggunaannya
        sebelum resep disimpan.
    </p>

    {{-- IDENTITAS PASIEN --}}
    <section class="patient-card" aria-label="Identitas pasien">
        <div>
            <div class="patient-label">NAMA PASIEN</div>
            <div class="patient-value">{{ $userPasien?->name ?? '-' }}</div>
        </div>

        <div>
            <div class="patient-label">NOMOR REKAM MEDIS</div>
            <div class="patient-rm">{{ $pasien?->nomor_rm ?? '-' }}</div>
        </div>

        <div>
            <div class="patient-label">TANGGAL PEMERIKSAAN</div>
            <div class="patient-value">
                {{ $pemeriksaan->tanggal_pemeriksaan?->format('d-m-Y H:i') ?? '-' }}
            </div>
        </div>
    </section>

    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-error" role="alert">
            <strong>Resep belum dapat disimpan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN PEMERIKSAAN --}}
    <section class="section-card">
        <div class="section-header">
            <h2 class="section-heading">Ringkasan Pemeriksaan</h2>
            <span class="section-kicker">DATA MEDIS</span>
        </div>

        <div class="section-body">
            <div class="summary-grid">
                <div>
                    <span class="summary-label">Keluhan pasien</span>
                    <div class="summary-value">{{ $pemeriksaan->keluhan ?: '-' }}</div>
                </div>

                <div>
                    <span class="summary-label">Dokter pemeriksa</span>
                    <div class="summary-value">{{ auth()->user()->name }}</div>
                </div>

                <div>
                    <span class="summary-label">Tekanan darah</span>
                    <div class="summary-value">{{ $pemeriksaan->tekanan_darah ?: '-' }}</div>
                </div>

                <div>
                    <span class="summary-label">Suhu tubuh</span>
                    <div class="summary-value">
                        {{ $pemeriksaan->suhu_tubuh !== null ? $pemeriksaan->suhu_tubuh . ' °C' : '-' }}
                    </div>
                </div>

                <div>
                    <span class="summary-label">Berat badan</span>
                    <div class="summary-value">
                        {{ $pemeriksaan->berat_badan !== null ? $pemeriksaan->berat_badan . ' kg' : '-' }}
                    </div>
                </div>

                <div>
                    <span class="summary-label">Tinggi badan</span>
                    <div class="summary-value">
                        {{ $pemeriksaan->tinggi_badan !== null ? $pemeriksaan->tinggi_badan . ' cm' : '-' }}
                    </div>
                </div>
            </div>

            <div class="diagnosis-box">
                <span class="summary-label">DIAGNOSIS DOKTER</span>
                <div class="summary-value">{{ $pemeriksaan->diagnosis ?: '-' }}</div>
            </div>
        </div>
    </section>

    {{-- FORM RESEP --}}
    <form
        action="{{ route('dokter.resep.store', $pemeriksaan->id) }}"
        method="POST"
        id="prescription-form"
    >
        @csrf

        <section class="section-card">
            <div class="section-header">
                <h2 class="section-heading">Daftar Obat Resep</h2>
                <span class="section-kicker">MAKSIMAL 20 JENIS OBAT</span>
            </div>

            <div class="section-body">

                @if($obats->isEmpty())
                    <div class="alert alert-warning">
                        Belum ada obat aktif di database farmasi.
                        Hubungi petugas farmasi untuk menambahkan atau
                        mengaktifkan data obat terlebih dahulu.
                    </div>
                @else
                    <div class="stock-legend" aria-label="Keterangan status stok">
                        <span class="legend-item">
                            <span class="legend-dot green"></span>
                            Stok tersedia
                        </span>
                        <span class="legend-item">
                            <span class="legend-dot yellow"></span>
                            Stok menipis
                        </span>
                        <span class="legend-item">
                            <span class="legend-dot red"></span>
                            Stok kosong
                        </span>
                    </div>
                @endif

                <div
                    id="items-container"
                    data-next-index="{{ $nextItemIndex }}"
                >
                    @foreach($oldItems as $index => $item)
                        @php
                            $selectedObat = $item['obat_id'] ?? '';
                        @endphp

                        <div class="medicine-item">
                            <div class="medicine-heading">
                                <strong class="medicine-title">
                                    OBAT {{ $loop->iteration }}
                                </strong>

                                <button
                                    type="button"
                                    class="remove-button"
                                    aria-label="Hapus obat {{ $loop->iteration }}"
                                >
                                    Hapus obat
                                </button>
                            </div>

                            <div class="medicine-body">
                                <div class="form-grid">

                                    <div class="field full">
                                        <label class="field-label">
                                            Pilih obat <span class="required">*</span>
                                        </label>

                                        <select
                                            name="items[{{ $index }}][obat_id]"
                                            class="form-control obat-select"
                                            required
                                        >
                                            <option value="">-- Pilih obat --</option>

                                            @foreach($obats as $obat)
                                                <option
                                                    value="{{ $obat->id }}"
                                                    data-detail="{{ ($obat->kategori ?: 'Tanpa kategori') . ' · ' . ($obat->bentuk_sediaan ?: '-') }}"
                                                    data-unit="{{ $obat->satuan }}"
                                                    data-stock="{{ (int) $obat->stok_tersedia_total }}"
                                                    data-minimum="{{ (int) $obat->stok_minimum }}"
                                                    data-status="{{ $obat->status_stok }}"
                                                    @selected((string) $selectedObat === (string) $obat->id)
                                                >
                                                    {{ $obat->kode_obat }} — {{ $obat->nama_obat }}
                                                    (Stok: {{ (int) $obat->stok_tersedia_total }} {{ $obat->satuan }})
                                                </option>
                                            @endforeach
                                        </select>

                                        <div class="stock-panel" aria-live="polite">
                                            <div class="stock-info">
                                                <span class="stock-label">INFORMASI KETERSEDIAAN</span>
                                                <div class="stock-amount">Belum memilih obat</div>
                                                <p class="stock-description">
                                                    Pilih obat untuk melihat stok layak pakai.
                                                </p>
                                            </div>
                                            <span class="stock-badge">BELUM DIPILIH</span>
                                        </div>

                                        @error("items.$index.obat_id")
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field">
                                        <label class="field-label">
                                            Dosis <span class="required">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $index }}][dosis]"
                                            class="form-control"
                                            value="{{ old("items.$index.dosis", $item['dosis'] ?? '') }}"
                                            maxlength="100"
                                            placeholder="Contoh: 500 mg"
                                            required
                                        >
                                        @error("items.$index.dosis")
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field">
                                        <label class="field-label">
                                            Frekuensi <span class="required">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $index }}][frekuensi]"
                                            class="form-control"
                                            value="{{ old("items.$index.frekuensi", $item['frekuensi'] ?? '') }}"
                                            maxlength="100"
                                            placeholder="Contoh: 3 kali sehari"
                                            required
                                        >
                                        @error("items.$index.frekuensi")
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field">
                                        <label class="field-label">
                                            Jumlah <span class="required">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            name="items[{{ $index }}][jumlah]"
                                            class="form-control quantity-input"
                                            value="{{ old("items.$index.jumlah", $item['jumlah'] ?? '') }}"
                                            min="1"
                                            step="1"
                                            placeholder="Contoh: 10"
                                            required
                                        >
                                        <p class="form-hint">
                                            Masukkan jumlah sesuai satuan obat.
                                        </p>
                                        <div class="quantity-warning" role="status"></div>
                                        @error("items.$index.jumlah")
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field">
                                        <label class="field-label">Satuan obat</label>
                                        <input
                                            type="text"
                                            class="form-control unit-display"
                                            placeholder="Otomatis dari database"
                                            readonly
                                        >
                                    </div>

                                    <div class="field full">
                                        <label class="field-label">
                                            Aturan pakai <span class="required">*</span>
                                        </label>
                                        <textarea
                                            name="items[{{ $index }}][aturan_pakai]"
                                            class="form-control"
                                            placeholder="Tuliskan aturan penggunaan obat..."
                                            required
                                        >{{ old("items.$index.aturan_pakai", $item['aturan_pakai'] ?? '') }}</textarea>
                                        @error("items.$index.aturan_pakai")
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field full">
                                        <label class="field-label">Catatan obat</label>
                                        <textarea
                                            name="items[{{ $index }}][catatan]"
                                            class="form-control"
                                            placeholder="Catatan tambahan untuk obat ini (opsional)..."
                                        >{{ old("items.$index.catatan", $item['catatan'] ?? '') }}</textarea>
                                        @error("items.$index.catatan")
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button
                    type="button"
                    id="add-item"
                    class="add-button"
                    @disabled($obats->isEmpty())
                >
                    + Tambahkan obat
                </button>

                <p class="form-hint">
                    Setiap obat dapat memiliki dosis, frekuensi, dan aturan pakai berbeda.
                </p>
            </div>
        </section>

        {{-- CATATAN RESEP --}}
        <section class="section-card">
            <div class="section-header">
                <h2 class="section-heading">Catatan Resep</h2>
                <span class="section-kicker">INFORMASI TAMBAHAN</span>
            </div>

            <div class="section-body">
                <label for="catatan-resep" class="field-label">
                    Catatan untuk petugas farmasi
                </label>

                <textarea
                    id="catatan-resep"
                    name="catatan"
                    class="form-control"
                    placeholder="Masukkan catatan tambahan untuk petugas farmasi..."
                >{{ old('catatan') }}</textarea>

                @error('catatan')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
        </section>

        {{-- TOMBOL AKSI --}}
        <div class="action-bar">
            <div class="action-note">
                Resep akan disimpan dengan status <strong>menunggu</strong>.<br>
                Stok belum dikurangi pada tahap pembuatan resep.
            </div>

            <div class="action-buttons">
                <a
                    href="{{ route('dokter.pasien.show', $pemeriksaan->pasien_id) }}"
                    class="button button-secondary"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="button button-primary"
                    id="save-button"
                    @disabled($obats->isEmpty())
                >
                    Simpan resep
                </button>
            </div>
        </div>
    </form>
</main>

<footer class="site-footer">
    © {{ date('Y') }} RS ANDALUCIA — Medical Information System
</footer>

{{-- TEMPLATE UNTUK OBAT TAMBAHAN --}}
<template id="item-template">
    <div class="medicine-item">
        <div class="medicine-heading">
            <strong class="medicine-title">OBAT</strong>
            <button type="button" class="remove-button">Hapus obat</button>
        </div>

        <div class="medicine-body">
            <div class="form-grid">

                <div class="field full">
                    <label class="field-label">
                        Pilih obat <span class="required">*</span>
                    </label>

                    <select
                        name="items[__INDEX__][obat_id]"
                        class="form-control obat-select"
                        required
                    >
                        <option value="">-- Pilih obat --</option>

                        @foreach($obats as $obat)
                            <option
                                value="{{ $obat->id }}"
                                data-detail="{{ ($obat->kategori ?: 'Tanpa kategori') . ' · ' . ($obat->bentuk_sediaan ?: '-') }}"
                                data-unit="{{ $obat->satuan }}"
                                data-stock="{{ (int) $obat->stok_tersedia_total }}"
                                data-minimum="{{ (int) $obat->stok_minimum }}"
                                data-status="{{ $obat->status_stok }}"
                            >
                                {{ $obat->kode_obat }} — {{ $obat->nama_obat }}
                                (Stok: {{ (int) $obat->stok_tersedia_total }} {{ $obat->satuan }})
                            </option>
                        @endforeach
                    </select>

                    <div class="stock-panel" aria-live="polite">
                        <div class="stock-info">
                            <span class="stock-label">INFORMASI KETERSEDIAAN</span>
                            <div class="stock-amount">Belum memilih obat</div>
                            <p class="stock-description">
                                Pilih obat untuk melihat stok layak pakai.
                            </p>
                        </div>
                        <span class="stock-badge">BELUM DIPILIH</span>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">
                        Dosis <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        name="items[__INDEX__][dosis]"
                        class="form-control"
                        maxlength="100"
                        placeholder="Contoh: 500 mg"
                        required
                    >
                </div>

                <div class="field">
                    <label class="field-label">
                        Frekuensi <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        name="items[__INDEX__][frekuensi]"
                        class="form-control"
                        maxlength="100"
                        placeholder="Contoh: 3 kali sehari"
                        required
                    >
                </div>

                <div class="field">
                    <label class="field-label">
                        Jumlah <span class="required">*</span>
                    </label>
                    <input
                        type="number"
                        name="items[__INDEX__][jumlah]"
                        class="form-control quantity-input"
                        min="1"
                        step="1"
                        placeholder="Contoh: 10"
                        required
                    >
                    <p class="form-hint">Masukkan jumlah sesuai satuan obat.</p>
                    <div class="quantity-warning" role="status"></div>
                </div>

                <div class="field">
                    <label class="field-label">Satuan obat</label>
                    <input
                        type="text"
                        class="form-control unit-display"
                        placeholder="Otomatis dari database"
                        readonly
                    >
                </div>

                <div class="field full">
                    <label class="field-label">
                        Aturan pakai <span class="required">*</span>
                    </label>
                    <textarea
                        name="items[__INDEX__][aturan_pakai]"
                        class="form-control"
                        placeholder="Tuliskan aturan penggunaan obat..."
                        required
                    ></textarea>
                </div>

                <div class="field full">
                    <label class="field-label">Catatan obat</label>
                    <textarea
                        name="items[__INDEX__][catatan]"
                        class="form-control"
                        placeholder="Catatan tambahan untuk obat ini (opsional)..."
                    ></textarea>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('items-container');
    const template = document.getElementById('item-template');
    const addButton = document.getElementById('add-item');
    const form = document.getElementById('prescription-form');
    const saveButton = document.getElementById('save-button');

    let nextIndex = Number(container.dataset.nextIndex || 0);
    const maxItems = 20;

    function updateMedicineInfo(row) {
        const select = row.querySelector('.obat-select');
        const stockPanel = row.querySelector('.stock-panel');
        const stockAmount = row.querySelector('.stock-amount');
        const stockDescription = row.querySelector('.stock-description');
        const stockBadge = row.querySelector('.stock-badge');
        const unitDisplay = row.querySelector('.unit-display');
        const quantityInput = row.querySelector('.quantity-input');
        const quantityWarning = row.querySelector('.quantity-warning');

        const option = select.selectedOptions[0];

        stockPanel.classList.remove(
            'stock-tersedia',
            'stock-menipis',
            'stock-kosong'
        );

        quantityWarning.classList.remove('is-visible');
        quantityWarning.textContent = '';

        if (!option || !option.value) {
            stockAmount.textContent = 'Belum memilih obat';
            stockDescription.textContent =
                'Pilih obat untuk melihat stok layak pakai.';
            stockBadge.textContent = 'BELUM DIPILIH';
            unitDisplay.value = '';
            return;
        }

        const stock = Number(option.dataset.stock || 0);
        const minimum = Number(option.dataset.minimum || 0);
        const unit = option.dataset.unit || '';
        const detail = option.dataset.detail || '-';
        const status = option.dataset.status || 'kosong';

        const labels = {
            tersedia: 'TERSEDIA',
            menipis: 'STOK MENIPIS',
            kosong: 'STOK KOSONG'
        };

        stockPanel.classList.add('stock-' + status);
        stockAmount.textContent = stock.toLocaleString('id-ID') + ' ' + unit;
        stockBadge.textContent = labels[status] || 'PERIKSA STOK';
        stockDescription.textContent =
            detail + ' · Batas minimum: ' +
            minimum.toLocaleString('id-ID') + ' ' + unit;

        unitDisplay.value = unit;

        updateQuantityWarning(row);
    }

    function updateQuantityWarning(row) {
        const select = row.querySelector('.obat-select');
        const quantityInput = row.querySelector('.quantity-input');
        const warning = row.querySelector('.quantity-warning');

        const option = select.selectedOptions[0];

        warning.classList.remove('is-visible');
        warning.textContent = '';

        if (!option || !option.value || quantityInput.value === '') {
            return;
        }

        const requested = Number(quantityInput.value);
        const available = Number(option.dataset.stock || 0);
        const unit = option.dataset.unit || 'unit';

        if (!Number.isFinite(requested) || requested <= 0) {
            return;
        }

        if (available <= 0) {
            warning.textContent =
                'Perhatian: stok obat ini kosong. Resep tetap dapat dibuat, tetapi farmasi perlu memeriksa ketersediaan atau alternatif obat.';
            warning.classList.add('is-visible');
            return;
        }

        if (requested > available) {
            warning.textContent =
                'Jumlah yang diminta (' + requested + ' ' + unit +
                ') melebihi stok layak pakai saat ini (' +
                available + ' ' + unit +
                '). Resep tetap dapat dibuat dan perlu dikonfirmasi oleh farmasi.';
            warning.classList.add('is-visible');
        }
    }

    function updateRows() {
        const rows = container.querySelectorAll('.medicine-item');

        rows.forEach(function (row, index) {
            const title = row.querySelector('.medicine-title');
            const removeButton = row.querySelector('.remove-button');

            title.textContent = 'OBAT ' + (index + 1);
            removeButton.disabled = rows.length <= 1;
            removeButton.setAttribute(
                'aria-label',
                'Hapus obat ' + (index + 1)
            );
        });

        addButton.disabled = rows.length >= maxItems;
    }

    function bindRow(row) {
        const select = row.querySelector('.obat-select');
        const quantityInput = row.querySelector('.quantity-input');
        const removeButton = row.querySelector('.remove-button');

        select.addEventListener('change', function () {
            updateMedicineInfo(row);
        });

        quantityInput.addEventListener('input', function () {
            updateQuantityWarning(row);
        });

        removeButton.addEventListener('click', function () {
            const rows = container.querySelectorAll('.medicine-item');

            if (rows.length <= 1) {
                return;
            }

            row.remove();
            updateRows();
        });

        updateMedicineInfo(row);
    }

    // Aktifkan baris obat yang sudah tampil, termasuk data old input.
    container.querySelectorAll('.medicine-item').forEach(bindRow);

    // Tambahkan baris obat baru.
    addButton.addEventListener('click', function () {
        const currentCount =
            container.querySelectorAll('.medicine-item').length;

        if (currentCount >= maxItems) {
            return;
        }

        const fragment = template.content.cloneNode(true);
        const row = fragment.querySelector('.medicine-item');

        row.querySelectorAll('[name]').forEach(function (input) {
            input.name = input.name.replaceAll('__INDEX__', nextIndex);
        });

        nextIndex++;

        container.appendChild(fragment);

        const newRow = container.querySelector('.medicine-item:last-child');

        bindRow(newRow);
        updateRows();
    });

    // Cegah pengiriman form berulang kali.
    form.addEventListener('submit', function () {
        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan resep...';
    });

    updateRows();
});
</script>

</body>
</html>
