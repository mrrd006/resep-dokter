<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

use App\Models\Pemeriksaan;
use App\Models\Resep;
use App\Models\Obat;

class ResepDokterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PEMBATASAN AKSES DOKTER
    |--------------------------------------------------------------------------
    */

    private function pastikanDokter(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'dokter',
            403,
            'Akses hanya untuk dokter.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM PEMBUATAN RESEP
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan formulir pembuatan resep.
     */
    public function create(Pemeriksaan $pemeriksaan)
    {
        $this->pastikanDokter();

        // Memastikan pemeriksaan milik dokter yang login.
        abort_unless(
            (int) $pemeriksaan->dokter_id === (int) Auth::id(),
            403,
            'Pemeriksaan ini bukan milik Anda.'
        );

        $pemeriksaan->load([
            'pasien.user',
            'resep',
        ]);

        // Mencegah pembuatan resep ganda.
        if ($pemeriksaan->resep) {
            return redirect()
                ->route('dokter.pasien.show', $pemeriksaan->pasien_id)
                ->with(
                    'error',
                    'Pemeriksaan ini sudah memiliki resep.'
                );
        }

        // Menghitung stok dari batch yang belum kedaluwarsa.
        $hariIni = today();

        $obats = Obat::query()
            ->where('aktif', true)

            ->withSum([
                'batchObats as stok_tersedia_total' => function ($query) use ($hariIni) {

                    $query->where('stok_tersedia', '>', 0)
                        ->whereDate('tanggal_kedaluwarsa', '>', $hariIni);

                },
            ], 'stok_tersedia')

            ->orderBy('nama_obat')

            ->get([
                'id',
                'kode_obat',
                'nama_obat',
                'kategori',
                'bentuk_sediaan',
                'satuan',
                'stok_minimum',
            ]);

        // Menentukan status ketersediaan stok.
        $obats->each(function ($obat) {

            $stok = (int) ($obat->stok_tersedia_total ?? 0);

            $minimum = (int) ($obat->stok_minimum ?? 0);

            $status = match (true) {
                $stok <= 0 => 'kosong',
                $stok <= $minimum => 'menipis',
                default => 'tersedia',
            };

            $obat->setAttribute(
                'stok_tersedia_total',
                $stok
            );

            $obat->setAttribute(
                'status_stok',
                $status
            );

        });

        return view('dokter.resep.create', compact(
            'pemeriksaan',
            'obats'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN RESEP
    |--------------------------------------------------------------------------
    */

    /**
     * Memvalidasi dan menyimpan resep dokter.
     */
    public function store(
        Request $request,
        Pemeriksaan $pemeriksaan
    ) {
        $this->pastikanDokter();

        // Memastikan pemeriksaan milik dokter yang login.
        abort_unless(
            (int) $pemeriksaan->dokter_id === (int) Auth::id(),
            403,
            'Pemeriksaan ini bukan milik Anda.'
        );

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INPUT
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'catatan' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],

            'items.*.obat_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('obats', 'id')
                    ->where('aktif', true),
            ],

            'items.*.dosis' => [
                'required',
                'string',
                'max:100',
            ],

            'items.*.frekuensi' => [
                'required',
                'string',
                'max:100',
            ],

            'items.*.aturan_pakai' => [
                'required',
                'string',
                'max:1000',
            ],

            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'items.*.catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | TRANSAKSI DATABASE
        |--------------------------------------------------------------------------
        */

        $resep = DB::transaction(function () use (
            $validated,
            $pemeriksaan
        ) {

            // Mengunci pemeriksaan untuk mencegah resep ganda.
            $pemeriksaanTerkunci = Pemeriksaan::query()
                ->whereKey($pemeriksaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Validasi ulang kepemilikan pemeriksaan.
            abort_unless(
                (int) $pemeriksaanTerkunci->dokter_id === (int) Auth::id(),
                403,
                'Akses pemeriksaan ditolak.'
            );

            // Memastikan pemeriksaan belum memiliki resep.
            if ($pemeriksaanTerkunci->resep()->exists()) {

                throw ValidationException::withMessages([
                    'items' =>
                        'Pemeriksaan ini sudah memiliki resep.',
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | VALIDASI OBAT
            |--------------------------------------------------------------------------
            */

            $obatIds = collect($validated['items'])
                ->pluck('obat_id')
                ->unique()
                ->values();

            // Mengunci data obat berdasarkan urutan ID.
            $obats = Obat::query()
                ->where('aktif', true)
                ->whereIn('id', $obatIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($obats->count() !== $obatIds->count()) {

                throw ValidationException::withMessages([
                    'items' =>
                        'Ada obat yang tidak aktif atau tidak tersedia.',
                ]);

            }


            /*
            |--------------------------------------------------------------------------
            | MEMBUAT NOMOR RESEP
            |--------------------------------------------------------------------------
            */

            $nomorResep = 'RSP-'
                . now()->format('Ymd')
                . '-'
                . str_pad(
                    (string) $pemeriksaanTerkunci->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                );


            /*
            |--------------------------------------------------------------------------
            | MENYIMPAN RESEP UTAMA
            |--------------------------------------------------------------------------
            */

            $resep = Resep::create([

                'pemeriksaan_id' => $pemeriksaanTerkunci->id,

                'nomor_resep' => $nomorResep,

                'tanggal_resep' => today()->toDateString(),

                'status' => 'menunggu',

                'catatan' => $validated['catatan'] ?? null,

            ]);


            /*
            |--------------------------------------------------------------------------
            | MENYIMPAN RINCIAN OBAT
            |--------------------------------------------------------------------------
            */

            foreach ($validated['items'] as $item) {

                $obat = $obats->get($item['obat_id']);

                if (!$obat) {
                    throw ValidationException::withMessages([
                        'items' => 'Data obat tidak ditemukan.',
                    ]);
                }

                $resep->details()->create([

                    'obat_id' => $obat->id,

                    'dosis' => $item['dosis'],

                    'frekuensi' => $item['frekuensi'],

                    'aturan_pakai' => $item['aturan_pakai'],

                    'jumlah' => (int) $item['jumlah'],

                    'satuan' => $obat->satuan,

                    'catatan' => $item['catatan'] ?? null,

                ]);

            }

            return $resep;

        }, 3);


        /*
        |--------------------------------------------------------------------------
        | REDIRECT SETELAH BERHASIL
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('dokter.pasien.show', $pemeriksaan->pasien_id)
            ->with(
                'success',
                'Resep ' . $resep->nomor_resep .
                ' berhasil dibuat dan menunggu farmasi.'
            );
    }
}
