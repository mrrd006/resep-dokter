<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Resep;
use App\Models\BatchObat;

class ResepFarmasiController extends Controller
{
    /**
     * Memastikan hanya petugas farmasi yang dapat mengakses.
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
    | DAFTAR RESEP MASUK
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->pastikanFarmasi();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:menunggu,diproses,diserahkan,selesai,dibatalkan,ditolak',
            ],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? '';

        // Mengambil data resep beserta relasinya.
        $query = Resep::with([
            'pemeriksaan.pasien.user',
            'pemeriksaan.dokter',
            'details.obat',
        ]);

        // Pencarian berdasarkan nomor resep,
        // nomor RM, nama pasien, atau email.
        $query->when($search !== '', function ($q) use ($search) {

            $q->where(function ($subQuery) use ($search) {

                $subQuery->where(
                    'nomor_resep',
                    'like',
                    "%{$search}%"
                )

                ->orWhereHas('pemeriksaan.pasien', function ($pasienQuery) use ($search) {

                    $pasienQuery->where(
                        'nomor_rm',
                        'like',
                        "%{$search}%"
                    )

                    ->orWhereHas('user', function ($userQuery) use ($search) {

                        $userQuery->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )->orWhere(
                            'email',
                            'like',
                            "%{$search}%"
                        );

                    });

                });

            });

        });

        // Filter status resep.
        $query->when($status !== '', function ($q) use ($status) {
            $q->where('status', $status);
        });

        // Statistik keseluruhan resep.
        $totalMenunggu = Resep::where('status', 'menunggu')->count();

        $totalDiserahkan = Resep::whereIn('status', [
            'diserahkan',
            'selesai',
        ])->count();

        $totalResep = Resep::count();

        // Daftar resep terbaru.
        $reseps = $query
            ->orderByDesc('tanggal_resep')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('farmasi.resep.index', compact(
            'reseps',
            'search',
            'status',
            'totalMenunggu',
            'totalDiserahkan',
            'totalResep'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL RESEP
    |--------------------------------------------------------------------------
    */

    public function show(Resep $resep)
    {
        $this->pastikanFarmasi();

        $resep->load([
            'pemeriksaan.pasien.user',
            'pemeriksaan.dokter',
            'details.obat',
        ]);

        // Ambil ID obat dalam resep.
        $obatIds = $resep->details
            ->pluck('obat_id')
            ->filter()
            ->unique();

        // Hitung stok dari batch yang masih layak digunakan.
        $stokLayakPerObat = collect();

        if ($obatIds->isNotEmpty()) {

            $stokLayakPerObat = BatchObat::query()
                ->whereIn('obat_id', $obatIds)
                ->where('stok_tersedia', '>', 0)
                ->whereDate('tanggal_kedaluwarsa', '>', today())
                ->whereHas('obat', function ($query) {
                    $query->where('aktif', true);
                })
                ->select('obat_id')
                ->selectRaw('SUM(stok_tersedia) AS total_stok')
                ->groupBy('obat_id')
                ->pluck('total_stok', 'obat_id');
        }

        return view('farmasi.resep.show', compact(
            'resep',
            'stokLayakPerObat'
        ));
    }
}
