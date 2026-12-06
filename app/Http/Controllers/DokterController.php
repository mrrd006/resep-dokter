<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pasien;
use App\Models\Pemeriksaan;

class DokterController extends Controller
{
    /**
     * Memastikan hanya dokter yang dapat mengakses.
     */
    private function pastikanDokter(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'dokter',
            403,
            'Akses hanya untuk dokter.'
        );
    }

    /**
     * Dashboard dokter.
     */
    public function dashboard()
    {
        $this->pastikanDokter();

        $user = Auth::user();

        $totalPasien = Pasien::count();

        $totalPemeriksaan = Pemeriksaan::where(
            'dokter_id',
            $user->id
        )->count();

        $pemeriksaanHariIni = Pemeriksaan::where(
            'dokter_id',
            $user->id
        )
            ->whereDate('tanggal_pemeriksaan', today())
            ->count();

        $pemeriksaanTerbaru = Pemeriksaan::with('pasien.user')
            ->where('dokter_id', $user->id)
            ->latest('tanggal_pemeriksaan')
            ->take(5)
            ->get();

        return view('dashboard.dokter', compact(
            'user',
            'totalPasien',
            'totalPemeriksaan',
            'pemeriksaanHariIni',
            'pemeriksaanTerbaru'
        ));
    }

    /**
     * Menampilkan daftar pasien.
     */
    public function indexPasien(Request $request)
    {
        $this->pastikanDokter();

        $search = trim($request->input('search', ''));

        $pasiens = Pasien::with('user')
            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('nomor_rm', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {

                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");

                        });

                });

            })
            ->orderBy('nomor_rm')
            ->paginate(10)
            ->withQueryString();

        return view('dokter.pasien.index', compact(
            'pasiens',
            'search'
        ));
    }

    /**
     * Menampilkan detail pasien dan riwayat pemeriksaan.
     */
    public function showPasien(Pasien $pasien)
    {
        $this->pastikanDokter();

        $pasien->load([
            'user',
            'pemeriksaans.dokter',
            'pemeriksaans.resep'
        ]);

        $pemeriksaans = $pasien->pemeriksaans
            ->sortByDesc('tanggal_pemeriksaan');

        return view('dokter.pasien.show', compact(
            'pasien',
            'pemeriksaans'
        ));
    }

    /**
     * Menampilkan formulir pemeriksaan pasien.
     */
    public function createPemeriksaan(Pasien $pasien)
    {
        $this->pastikanDokter();

        $pasien->load('user');

        return view('dokter.pasien.pemeriksaan', compact(
            'pasien'
        ));
    }

    /**
     * Menyimpan hasil pemeriksaan pasien.
     */
    public function storePemeriksaan(
        Request $request,
        Pasien $pasien
    ) {
        $this->pastikanDokter();

        $validated = $request->validate([

            'keluhan' => [
                'required',
                'string',
            ],

            'tekanan_darah' => [
                'nullable',
                'string',
                'max:20',
            ],

            'suhu_tubuh' => [
                'nullable',
                'numeric',
                'between:25,45',
            ],

            'berat_badan' => [
                'nullable',
                'numeric',
                'between:0.1,500',
            ],

            'tinggi_badan' => [
                'nullable',
                'numeric',
                'between:0.1,300',
            ],

            'diagnosis' => [
                'required',
                'string',
            ],

            'catatan_dokter' => [
                'nullable',
                'string',
            ],

        ]);

        Pemeriksaan::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => Auth::id(),
            'tanggal_pemeriksaan' => now(),

            'keluhan' => $validated['keluhan'],
            'tekanan_darah' => $validated['tekanan_darah'] ?? null,
            'suhu_tubuh' => $validated['suhu_tubuh'] ?? null,
            'berat_badan' => $validated['berat_badan'] ?? null,
            'tinggi_badan' => $validated['tinggi_badan'] ?? null,
            'diagnosis' => $validated['diagnosis'],
            'catatan_dokter' => $validated['catatan_dokter'] ?? null,
        ]);

        return redirect()
            ->route('dokter.pasien.show', $pasien->id)
            ->with('success', 'Pemeriksaan berhasil disimpan.');
    }
}
