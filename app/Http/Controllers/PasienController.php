<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Resep;
use Illuminate\Support\Facades\Auth;

class PasienController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | VALIDASI AKSES PASIEN
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil profil pasien yang sedang login.
     * Mencegah role selain pasien mengakses data medis pasien.
     */
    private function pasienAktif(): Pasien
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->role === 'pasien',
            403,
            'Akses hanya untuk pasien.'
        );

        $pasien = $user->pasien;

        abort_unless(
            $pasien instanceof Pasien,
            404,
            'Profil pasien tidak ditemukan.'
        );

        return $pasien;
    }


    /*
    |--------------------------------------------------------------------------
    | QUERY RESEP BERDASARKAN KEPEMILIKAN PASIEN
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil resep yang hanya dimiliki pasien tertentu.
     * Seluruh fungsi resep pasien wajib menggunakan query ini.
     */
    private function queryResepPasien(Pasien $pasien)
    {
        return Resep::query()
            ->whereHas('pemeriksaan', function ($query) use ($pasien) {
                $query->where('pasien_id', $pasien->id);
            });
    }


    /*
    |--------------------------------------------------------------------------
    | RESEP SAYA
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan seluruh resep milik pasien yang login.
     */
    public function resepSaya()
    {
        $pasien = $this->pasienAktif();

        $reseps = $this->queryResepPasien($pasien)
            ->with([
                'pemeriksaan.dokter',
                'details.obat',
            ])
            ->orderByDesc('tanggal_resep')
            ->orderByDesc('id')
            ->paginate(10);

        return view('pasien.resep.index', compact(
            'pasien',
            'reseps'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PEMERIKSAAN
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan riwayat pemeriksaan pasien yang login.
     */
    public function riwayatPemeriksaan()
    {
        $pasien = $this->pasienAktif();

        $pemeriksaans = $pasien->pemeriksaans()
            ->with([
                'dokter',
                'resep',
            ])
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderByDesc('id')
            ->paginate(10);

        return view('pasien.riwayat.index', compact(
            'pasien',
            'pemeriksaans'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | INFORMASI OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan informasi obat berdasarkan resep pasien.
     */
    public function informasiObat()
    {
        $pasien = $this->pasienAktif();

        $reseps = $this->queryResepPasien($pasien)
            ->with([
                'pemeriksaan',
                'details.obat',
            ])
            ->orderByDesc('tanggal_resep')
            ->orderByDesc('id')
            ->paginate(10);

        return view('pasien.obat.index', compact(
            'pasien',
            'reseps'
        ));
    }
}

