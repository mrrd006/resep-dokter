
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pemeriksaan Pasien | RS ANDALUCIA</title>

    <style>
        :root {
            --navy: #173b60;
            --gold: #d6ad50;
            --bg: #f5f6f3;
            --text: #26394d;
            --muted: #82909d;
            --line: #e5e9ed;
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

        .header {
            background: var(--navy);
            color: white;
            border-bottom: 3px solid var(--gold);
        }

        .header-inner {
            max-width: 1100px;
            margin: auto;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-weight: 800;
            font-size: 19px;
        }

        .brand small {
            display: block;
            color: var(--gold);
            font-size: 10px;
            margin-top: 5px;
            letter-spacing: 1px;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto 60px;
            padding: 0 22px;
        }

        .back {
            display: inline-block;
            padding: 10px 14px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 4px;
            color: var(--navy);
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .eyebrow {
            color: #a58439;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        h1 {
            color: var(--navy);
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .patient {
            background: var(--navy);
            border-left: 5px solid var(--gold);
            color: white;
            padding: 20px 23px;
            margin-bottom: 22px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .patient strong {
            font-size: 16px;
        }

        .patient small {
            display: block;
            margin-top: 8px;
            color: #d5e0ea;
            font-size: 11px;
        }

        .patient .rm {
            color: var(--gold);
            font-weight: bold;
            font-size: 14px;
            align-self: center;
        }

        .card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .card-title {
            padding: 18px 22px;
            border-bottom: 1px solid var(--line);
            color: var(--navy);
            font-weight: bold;
            font-size: 14px;
        }

        .card-body {
            padding: 23px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #43566a;
        }

        .required {
            color: #bd5555;
        }

        input, textarea {
            width: 100%;
            border: 1px solid #dce3e9;
            padding: 12px 13px;
            border-radius: 4px;
            font-size: 13px;
            font-family: inherit;
            outline: none;
            background: white;
        }

        input:focus, textarea:focus {
            border-color: var(--navy);
        }

        textarea {
            resize: vertical;
            min-height: 105px;
            line-height: 1.6;
        }

        .hint {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
        }

        .error {
            color: #b44242;
            font-size: 11px;
            margin-top: 7px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 18px 22px;
            border-top: 1px solid var(--line);
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 4px;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-cancel {
            background: #f0f2f4;
            color: #5e6d7b;
        }

        .btn-save {
            background: var(--navy);
            color: white;
        }

        .btn-save:hover {
            background: #102b47;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #98a2aa;
            font-size: 10px;
        }

        @media(max-width: 650px) {
            .container {
                padding: 0 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .patient {
                flex-direction: column;
            }

            .patient .rm {
                align-self: flex-start;
            }

            .card-body {
                padding: 17px;
            }

            .actions {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="header-inner">
        <div class="brand">
            RS ANDALUCIA
            <small>MEDICAL INFORMATION SYSTEM</small>
        </div>

        <div style="font-size:12px">
            Dokter: {{ auth()->user()->name }}
        </div>
    </div>
</header>

<main class="container">

    <a href="{{ route('dokter.pasien.show', $pasien->id) }}"
       class="back">
        ← Kembali ke Detail Pasien
    </a>

    <div class="eyebrow">PELAYANAN MEDIS</div>

    <h1>Pemeriksaan Pasien</h1>

    <p class="subtitle">
        Catat hasil pemeriksaan dan diagnosis pasien.
        Pastikan informasi yang dimasukkan sesuai hasil pemeriksaan.
    </p>

    <section class="patient">
        <div>
            <strong>{{ $pasien->user?->name ?? '-' }}</strong>

            <small>
                {{ $pasien->jenis_kelamin ?? '-' }}
                &nbsp; | &nbsp;
                {{ $pasien->tanggal_lahir?->format('d-m-Y') ?? '-' }}
            </small>
        </div>

        <div class="rm">
            {{ $pasien->nomor_rm }}
        </div>
    </section>

    @if($errors->any())
        <div style="background:#fff0f0;color:#a43e3e;padding:15px;margin-bottom:18px;border:1px solid #f0cccc;border-radius:4px;font-size:12px">
            Periksa kembali formulir. Ada data yang belum sesuai.
        </div>
    @endif

    <form action="{{ route('dokter.pasien.pemeriksaan.store', $pasien->id) }}"
          method="POST">

        @csrf

        <section class="card">

            <div class="card-title">
                01. Keluhan dan Diagnosis
            </div>

            <div class="card-body">
                <div class="form-grid">

                    <div class="field full">
                        <label>
                            Keluhan Pasien <span class="required">*</span>
                        </label>

                        <textarea name="keluhan"
                            required
                            placeholder="Tuliskan keluhan yang disampaikan pasien...">{{ old('keluhan') }}</textarea>

                        @error('keluhan')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field full">
                        <label>
                            Diagnosis <span class="required">*</span>
                        </label>

                        <textarea name="diagnosis"
                            required
                            placeholder="Tuliskan hasil diagnosis dokter...">{{ old('diagnosis') }}</textarea>

                        @error('diagnosis')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

        </section>


        <section class="card">

            <div class="card-title">
                02. Hasil Pemeriksaan Fisik
            </div>

            <div class="card-body">

                <div class="form-grid">

                    <div class="field">
                        <label>Tekanan Darah</label>

                        <input type="text"
                            name="tekanan_darah"
                            value="{{ old('tekanan_darah') }}"
                            maxlength="20"
                            placeholder="Contoh: 120/80 mmHg">

                        @error('tekanan_darah')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Suhu Tubuh (°C)</label>

                        <input type="number"
                            name="suhu_tubuh"
                            value="{{ old('suhu_tubuh') }}"
                            step="0.1"
                            min="25"
                            max="45"
                            placeholder="Contoh: 36.5">

                        @error('suhu_tubuh')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Berat Badan (kg)</label>

                        <input type="number"
                            name="berat_badan"
                            value="{{ old('berat_badan') }}"
                            step="0.01"
                            min="0.1"
                            max="500"
                            placeholder="Contoh: 60.50">

                        @error('berat_badan')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Tinggi Badan (cm)</label>

                        <input type="number"
                            name="tinggi_badan"
                            value="{{ old('tinggi_badan') }}"
                            step="0.01"
                            min="0.1"
                            max="300"
                            placeholder="Contoh: 170.00">

                        @error('tinggi_badan')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <p class="hint">
                    Data pemeriksaan fisik dapat dikosongkan jika tidak diukur.
                </p>

            </div>

        </section>


        <section class="card">

            <div class="card-title">
                03. Catatan Dokter
            </div>

            <div class="card-body">

                <label>Catatan Tambahan</label>

                <textarea
                    name="catatan_dokter"
                    placeholder="Tuliskan saran, tindak lanjut, atau catatan tambahan...">{{ old('catatan_dokter') }}</textarea>

                @error('catatan_dokter')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

        </section>


        <div class="card actions">

            <a href="{{ route('dokter.pasien.show', $pasien->id) }}"
               class="btn btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn btn-save">
                Simpan Pemeriksaan
            </button>

        </div>

    </form>

</main>

<footer class="footer">
    © {{ date('Y') }} RS ANDALUCIA — Medical Information System
</footer>

</body>
</html>
