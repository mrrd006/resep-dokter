<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\BatchObat;
use App\Models\MutasiStok;
use App\Models\Resep;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class StokController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PEMBATASAN AKSES
    |--------------------------------------------------------------------------
    */

    private function pastikanFarmasi(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'farmasi',
            403,
            'Akses hanya untuk petugas farmasi.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | MONITORING BATCH
    |--------------------------------------------------------------------------
    */

    public function indexBatch(Request $request)
    {
        $this->pastikanFarmasi();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $hariIni = today();
        $batasPeringatan = $hariIni->copy()->addDays(30);
        $search = trim($validated['search'] ?? '');

        $query = BatchObat::query()
            ->with('obat')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nomor_batch', 'like', "%{$search}%")
                        ->orWhereHas('obat', function ($obatQuery) use ($search) {
                            $obatQuery->where('nama_obat', 'like', "%{$search}%")
                                ->orWhere('kode_obat', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('tanggal_kedaluwarsa')
            ->orderBy('id');

        $batches = $query
            ->paginate(10)
            ->withQueryString();

        $totalBatch = BatchObat::count();

        $batchKedaluwarsa = BatchObat::query()
            ->where('stok_tersedia', '>', 0)
            ->whereDate('tanggal_kedaluwarsa', '<=', $hariIni)
            ->count();

        $batchSegera = BatchObat::query()
            ->where('stok_tersedia', '>', 0)
            ->whereDate('tanggal_kedaluwarsa', '>', $hariIni)
            ->whereDate('tanggal_kedaluwarsa', '<=', $batasPeringatan)
            ->count();

        $stokHabis = BatchObat::query()
            ->where('stok_tersedia', '<=', 0)
            ->count();

        return view('farmasi.stok.batch', compact(
            'batches',
            'search',
            'totalBatch',
            'batchKedaluwarsa',
            'batchSegera',
            'stokHabis'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | STOK MASUK
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan formulir stok masuk.
     */
    public function createMasuk()
    {
        $this->pastikanFarmasi();

        $obats = Obat::query()
            ->where('aktif', true)
            ->orderBy('nama_obat')
            ->get();

        return view('farmasi.stok.masuk', compact('obats'));
    }


    /**
     * Menyimpan stok masuk dan data batch.
     */
    public function storeMasuk(Request $request)
    {
        $this->pastikanFarmasi();

        $validated = $request->validate([

            'obat_id' => [
                'required',
                'integer',
                'exists:obats,id',
            ],

            'nomor_batch' => [
                'required',
                'string',
                'max:50',
            ],

            'tanggal_masuk' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'tanggal_kedaluwarsa' => [
                'required',
                'date',
                'after:today',
                'after:tanggal_masuk',
            ],

            'jumlah' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ]);

        DB::transaction(function () use ($validated) {

            // Kunci data obat untuk mencegah transaksi bersamaan.
            $obat = Obat::query()
                ->whereKey($validated['obat_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$obat->aktif) {
                throw ValidationException::withMessages([
                    'obat_id' => 'Obat sudah nonaktif.',
                ]);
            }

            // Cari batch yang sudah terdaftar.
            $batch = BatchObat::query()
                ->where('obat_id', $obat->id)
                ->where('nomor_batch', $validated['nomor_batch'])
                ->lockForUpdate()
                ->first();

            $jumlah = (int) $validated['jumlah'];

            if ($batch) {

                // Pastikan tanggal kedaluwarsa tetap konsisten.
                $tanggalKedaluwarsa = Carbon::parse(
                    $batch->tanggal_kedaluwarsa
                )->toDateString();

                if ($tanggalKedaluwarsa !== $validated['tanggal_kedaluwarsa']) {
                    throw ValidationException::withMessages([
                        'nomor_batch' =>
                            'Nomor batch sudah terdaftar dengan tanggal kedaluwarsa berbeda.',
                    ]);
                }

                $stokSebelum = (int) $batch->stok_tersedia;

                $batch->jumlah_awal = (int) $batch->jumlah_awal + $jumlah;
                $batch->stok_tersedia = $stokSebelum + $jumlah;

                $batch->save();

            } else {

                $stokSebelum = 0;

                // Buat batch baru.
                $batch = BatchObat::create([
                    'obat_id' => $obat->id,
                    'nomor_batch' => $validated['nomor_batch'],
                    'tanggal_masuk' => $validated['tanggal_masuk'],
                    'tanggal_kedaluwarsa' => $validated['tanggal_kedaluwarsa'],
                    'jumlah_awal' => $jumlah,
                    'stok_tersedia' => $jumlah,
                    'keterangan' => $validated['keterangan'] ?? null,
                ]);
            }

            // Catat mutasi stok masuk.
            MutasiStok::create([
                'batch_obat_id' => $batch->id,
                'user_id' => Auth::id(),
                'jenis' => 'masuk',
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $batch->stok_tersedia,
                'tanggal_transaksi' => now(),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

        }, 3);

        return redirect()
            ->route('farmasi.stok.masuk')
            ->with('success', 'Stok obat berhasil ditambahkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | STOK KELUAR
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan formulir stok keluar.
     */
    public function createKeluar()
    {
        $this->pastikanFarmasi();

        $obats = Obat::query()
            ->where('aktif', true)
            ->orderBy('nama_obat')
            ->get();

        // Menghitung stok yang masih layak digunakan.
        $stokLayakPerObat = BatchObat::query()
            ->whereHas('obat', function ($query) {
                $query->where('aktif', true);
            })
            ->where('stok_tersedia', '>', 0)
            ->whereDate('tanggal_kedaluwarsa', '>', today())
            ->select('obat_id')
            ->selectRaw('SUM(stok_tersedia) AS total_stok')
            ->groupBy('obat_id')
            ->pluck('total_stok', 'obat_id');

        return view('farmasi.stok.keluar', compact(
            'obats',
            'stokLayakPerObat'
        ));
    }


    /**
     * Memproses stok keluar menggunakan FEFO.
     */
    public function storeKeluar(Request $request)
    {
        $this->pastikanFarmasi();

        $validated = $request->validate([

            'obat_id' => [
                'required',
                'integer',
                'exists:obats,id',
            ],

            'jumlah' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ]);

        $namaObat = DB::transaction(function () use ($validated) {

            // Kunci obat agar stok tidak digunakan bersamaan.
            $obat = Obat::query()
                ->whereKey($validated['obat_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$obat->aktif) {
                throw ValidationException::withMessages([
                    'obat_id' => 'Obat sudah nonaktif.',
                ]);
            }

            // Ambil batch berdasarkan FEFO.
            $batches = BatchObat::query()
                ->where('obat_id', $obat->id)
                ->where('stok_tersedia', '>', 0)
                ->whereDate('tanggal_kedaluwarsa', '>', today())
                ->orderBy('tanggal_kedaluwarsa')
                ->orderBy('tanggal_masuk')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $jumlahDiminta = (int) $validated['jumlah'];

            $totalStokLayak = (int) $batches->sum('stok_tersedia');

            if ($totalStokLayak < $jumlahDiminta) {
                throw ValidationException::withMessages([
                    'jumlah' =>
                        "Stok layak pakai tidak mencukupi. " .
                        "Stok tersedia: {$totalStokLayak} {$obat->satuan}.",
                ]);
            }

            $sisaPengeluaran = $jumlahDiminta;
            $waktuTransaksi = now();

            $keterangan = trim(
                (string) ($validated['keterangan'] ?? '')
            );

            if ($keterangan === '') {
                $keterangan = 'Pengeluaran obat menggunakan metode FEFO.';
            }

            foreach ($batches as $batch) {

                if ($sisaPengeluaran <= 0) {
                    break;
                }

                $stokSebelum = (int) $batch->stok_tersedia;

                $jumlahDiambil = min(
                    $stokSebelum,
                    $sisaPengeluaran
                );

                $batch->stok_tersedia = $stokSebelum - $jumlahDiambil;
                $batch->save();

                // Catat mutasi setiap batch.
                MutasiStok::create([
                    'batch_obat_id' => $batch->id,
                    'user_id' => Auth::id(),
                    'jenis' => 'keluar',
                    'jumlah' => $jumlahDiambil,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $batch->stok_tersedia,
                    'tanggal_transaksi' => $waktuTransaksi,
                    'keterangan' => $keterangan,
                ]);

                $sisaPengeluaran -= $jumlahDiambil;
            }

            if ($sisaPengeluaran > 0) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Pengeluaran stok tidak dapat diselesaikan.',
                ]);
            }

            return $obat->nama_obat;

        }, 3);

        return redirect()
            ->route('farmasi.stok.keluar')
            ->with(
                'success',
                "Pengeluaran {$validated['jumlah']} {$namaObat} berhasil dicatat menggunakan FEFO."
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RIWAYAT MUTASI STOK
    |--------------------------------------------------------------------------
    */

    public function indexMutasi(Request $request)
    {
        $this->pastikanFarmasi();

        $validated = $request->validate([

            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'jenis' => [
                'nullable',
                'in:masuk,keluar',
            ],

            'tanggal_mulai' => [
                'nullable',
                'date',
            ],

            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],

        ]);

        $search = trim($validated['search'] ?? '');
        $jenis = $validated['jenis'] ?? '';

        $query = MutasiStok::query()
            ->with([
                'batchObat.obat',
                'user',
            ]);

        // Pencarian obat, kode, batch, atau petugas.
        $query->when($search !== '', function ($query) use ($search) {

            $query->where(function ($q) use ($search) {

                $q->whereHas('batchObat', function ($batchQuery) use ($search) {

                    $batchQuery->where(
                        'nomor_batch',
                        'like',
                        "%{$search}%"
                    )

                    ->orWhereHas('obat', function ($obatQuery) use ($search) {

                        $obatQuery->where(
                            'nama_obat',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'kode_obat',
                            'like',
                            "%{$search}%"
                        );

                    });

                })

                ->orWhereHas('user', function ($userQuery) use ($search) {

                    $userQuery->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );

                });

            });

        });

        // Filter jenis transaksi.
        $query->when($jenis !== '', function ($query) use ($jenis) {
            $query->where('jenis', $jenis);
        });

        // Filter tanggal mulai.
        $query->when(
            $validated['tanggal_mulai'] ?? null,
            function ($query, $tanggal) {
                $query->whereDate('tanggal_transaksi', '>=', $tanggal);
            }
        );

        // Filter tanggal selesai.
        $query->when(
            $validated['tanggal_selesai'] ?? null,
            function ($query, $tanggal) {
                $query->whereDate('tanggal_transaksi', '<=', $tanggal);
            }
        );

        // Statistik mengikuti filter yang dipilih.
        $totalTransaksi = (clone $query)->count();

        $totalMasuk = (int) (clone $query)
            ->where('jenis', 'masuk')
            ->sum('jumlah');

        $totalKeluar = (int) (clone $query)
            ->where('jenis', 'keluar')
            ->sum('jumlah');

        $mutasis = $query
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('farmasi.stok.mutasi', compact(
            'mutasis',
            'totalTransaksi',
            'totalMasuk',
            'totalKeluar',
            'search',
            'jenis'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | PENYERAHAN RESEP
    |--------------------------------------------------------------------------
    */

    /**
     * Memproses penyerahan resep kepada pasien.
     *
     * Seluruh pengurangan stok dan mutasi dilakukan
     * dalam satu transaksi database.
     */
    public function serahkanResep(Resep $resep)
    {
        $this->pastikanFarmasi();

        $nomorResep = DB::transaction(function () use ($resep) {

            // Kunci resep agar tidak diproses dua kali.
            $resepTerkunci = Resep::query()
                ->whereKey($resep->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($resepTerkunci->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'resep' =>
                        'Resep ini sudah diproses atau tidak lagi berstatus menunggu.',
                ]);
            }

            // Ambil rincian resep berdasarkan urutan obat.
            $details = $resepTerkunci->details()
                ->orderBy('obat_id')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'resep' => 'Resep tidak memiliki rincian obat.',
                ]);
            }

            $pemeriksaan = $resepTerkunci->pemeriksaan()
                ->with('pasien')
                ->first();

            $nomorRM = $pemeriksaan?->pasien?->nomor_rm ?? '-';

            // Proses setiap obat berdasarkan ID untuk mengurangi deadlock.
            foreach ($details as $detail) {

                $obat = Obat::query()
                    ->whereKey($detail->obat_id)
                    ->lockForUpdate()
                    ->first();

                if (!$obat || !$obat->aktif) {
                    throw ValidationException::withMessages([
                        'resep' =>
                            'Salah satu obat dalam resep sudah tidak aktif atau tidak ditemukan.',
                    ]);
                }

                $jumlahDiminta = (int) $detail->jumlah;

                if ($jumlahDiminta < 1) {
                    throw ValidationException::withMessages([
                        'resep' =>
                            "Jumlah resep untuk {$obat->nama_obat} tidak valid.",
                    ]);
                }

                // Kurangi stok menggunakan FEFO.
                $this->kurangiStokResepDenganFefo(
                    $obat,
                    $jumlahDiminta,
                    $resepTerkunci->nomor_resep,
                    $nomorRM
                );
            }

            // Ubah status setelah semua obat berhasil dikeluarkan.
            $resepTerkunci->status = 'diserahkan';
            $resepTerkunci->save();

            return $resepTerkunci->nomor_resep;

        }, 3);

        return redirect()
            ->route('farmasi.resep.show', $resep->id)
            ->with(
                'success',
                "Resep {$nomorResep} berhasil diserahkan. Stok telah diperbarui menggunakan FEFO."
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER PENGURANGAN STOK RESEP
    |--------------------------------------------------------------------------
    */

    /**
     * Mengurangi stok satu jenis obat menggunakan FEFO.
     * Fungsi ini dipanggil di dalam transaksi serahkanResep().
     */
    private function kurangiStokResepDenganFefo(
        Obat $obat,
        int $jumlahDiminta,
        string $nomorResep,
        string $nomorRM
    ): void {

        // Ambil batch yang belum kedaluwarsa dan masih tersedia.
        $batches = BatchObat::query()
            ->where('obat_id', $obat->id)
            ->where('stok_tersedia', '>', 0)
            ->whereDate('tanggal_kedaluwarsa', '>', today())
            ->orderBy('tanggal_kedaluwarsa')
            ->orderBy('tanggal_masuk')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $totalStokLayak = (int) $batches->sum('stok_tersedia');

        // Pastikan stok mencukupi sebelum pengeluaran.
        if ($totalStokLayak < $jumlahDiminta) {
            throw ValidationException::withMessages([
                'resep' =>
                    "Stok {$obat->nama_obat} tidak mencukupi untuk resep {$nomorResep}. " .
                    "Dibutuhkan {$jumlahDiminta} {$obat->satuan}, " .
                    "tersedia {$totalStokLayak} {$obat->satuan}.",
            ]);
        }

        $sisaPengeluaran = $jumlahDiminta;
        $waktuTransaksi = now();

        $keterangan =
            "Penyerahan resep {$nomorResep} untuk pasien RM {$nomorRM}.";

        foreach ($batches as $batch) {

            if ($sisaPengeluaran <= 0) {
                break;
            }

            $stokSebelum = (int) $batch->stok_tersedia;

            $jumlahDiambil = min(
                $stokSebelum,
                $sisaPengeluaran
            );

            $batch->stok_tersedia = $stokSebelum - $jumlahDiambil;
            $batch->save();

            // Catat mutasi setiap batch yang digunakan.
            MutasiStok::create([
                'batch_obat_id' => $batch->id,
                'user_id' => Auth::id(),
                'jenis' => 'keluar',
                'jumlah' => $jumlahDiambil,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $batch->stok_tersedia,
                'tanggal_transaksi' => $waktuTransaksi,
                'keterangan' => $keterangan,
            ]);

            $sisaPengeluaran -= $jumlahDiambil;
        }

        // Pengaman tambahan.
        if ($sisaPengeluaran > 0) {
            throw ValidationException::withMessages([
                'resep' =>
                    "Pengeluaran stok {$obat->nama_obat} tidak dapat diselesaikan.",
            ]);
        }
    }
}
