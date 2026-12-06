<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Obat;
use App\Models\BatchObat;
use App\Models\User;
use App\Models\Pasien;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('login');
    }

    /**
     * Memproses login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    */

    /**
     * Mengarahkan pengguna ke dashboard sesuai role.
     */
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD FARMASI
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'farmasi') {

            $hariIni = today();
            $batasPeringatan = $hariIni->copy()->addDays(30);

            // Total jenis obat aktif.
            $totalJenisObat = Obat::where('aktif', true)
                ->count();

            // Total batch layak pakai dari obat aktif.
            $totalBatchLayak = BatchObat::query()
                ->where('stok_tersedia', '>', 0)
                ->whereDate('tanggal_kedaluwarsa', '>', $hariIni)
                ->whereHas('obat', function ($query) {
                    $query->where('aktif', true);
                })
                ->count();

            // Batch yang segera kedaluwarsa dalam 30 hari.
            $batchSegera = BatchObat::query()
                ->where('stok_tersedia', '>', 0)
                ->whereDate('tanggal_kedaluwarsa', '>', $hariIni)
                ->whereDate('tanggal_kedaluwarsa', '<=', $batasPeringatan)
                ->count();

            // Batch kedaluwarsa yang masih memiliki stok.
            $batchKedaluwarsa = BatchObat::query()
                ->where('stok_tersedia', '>', 0)
                ->whereDate('tanggal_kedaluwarsa', '<=', $hariIni)
                ->count();

            // Batch dengan masa kedaluwarsa lebih dari 30 hari.
            $batchLayak = BatchObat::query()
                ->where('stok_tersedia', '>', 0)
                ->whereDate('tanggal_kedaluwarsa', '>', $batasPeringatan)
                ->count();

            // Batch yang stoknya habis.
            $batchHabis = BatchObat::query()
                ->where('stok_tersedia', '<=', 0)
                ->count();

            // Distribusi obat aktif berdasarkan kategori.
            $distribusiKategori = Obat::query()
                ->where('aktif', true)
                ->selectRaw("
                    COALESCE(
                        NULLIF(TRIM(kategori), ''),
                        'Tanpa Kategori'
                    ) AS kategori,
                    COUNT(*) AS total
                ")
                ->groupByRaw("
                    COALESCE(
                        NULLIF(TRIM(kategori), ''),
                        'Tanpa Kategori'
                    )
                ")
                ->orderByDesc('total')
                ->get();

            // Data grafik kategori obat.
            $kategoriLabels = $distribusiKategori
                ->pluck('kategori')
                ->values();

            $kategoriValues = $distribusiKategori
                ->pluck('total')
                ->map(fn ($total) => (int) $total)
                ->values();

            // Data grafik status batch.
            $batchStatusLabels = [
                'Layak pakai (>30 hari)',
                'Segera kedaluwarsa (30 hari)',
                'Kedaluwarsa',
                'Stok habis',
            ];

            $batchStatusValues = [
                $batchLayak,
                $batchSegera,
                $batchKedaluwarsa,
                $batchHabis,
            ];

            return view('dashboard.farmasi', compact(
                'user',
                'totalJenisObat',
                'totalBatchLayak',
                'batchSegera',
                'batchKedaluwarsa',
                'kategoriLabels',
                'kategoriValues',
                'batchStatusLabels',
                'batchStatusValues'
            ));
        }


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD DOKTER
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'dokter') {
            return redirect()->route('dokter.dashboard');
        }


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD PASIEN
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'pasien') {

            // Mengambil profil pasien yang terhubung dengan akun.
            $pasien = $user->pasien;

            // Mengambil riwayat pemeriksaan beserta dokter,
            // resep, rincian obat, dan informasi obat.
            $pemeriksaans = $pasien
                ? $pasien->pemeriksaans()
                    ->with([
                        'dokter',
                        'resep.details.obat',
                    ])
                    ->orderByDesc('tanggal_pemeriksaan')
                    ->orderByDesc('id')
                    ->get()
                : collect();

            return view('dashboard.pasien', compact(
                'user',
                'pasien',
                'pemeriksaans'
            ));
        }


        // Menolak role yang tidak dikenali.
        abort(403, 'Role pengguna tidak dikenali.');
    }


    /*
    |--------------------------------------------------------------------------
    | REGISTRASI PASIEN
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan halaman registrasi pasien.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Memproses registrasi akun dan profil pasien.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'tanggal_lahir' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'jenis_kelamin' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],

            'no_telepon' => [
                'required',
                'string',
                'max:20',
            ],

            'alamat' => [
                'required',
                'string',
                'max:1000',
            ],

        ]);

        // Membuat akun dan profil pasien dalam satu transaksi.
        DB::transaction(function () use ($validated) {

            // Membuat akun pengguna.
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'pasien',
            ]);

            // Membuat nomor rekam medis otomatis.
            $nomorRM = 'RM-' . str_pad(
                (string) $user->id,
                6,
                '0',
                STR_PAD_LEFT
            );

            // Membuat profil pasien.
            Pasien::create([
                'user_id' => $user->id,
                'nomor_rm' => $nomorRM,
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'no_telepon' => $validated['no_telepon'],
                'alamat' => $validated['alamat'],
            ]);
        });

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Registrasi berhasil. Silakan login.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    /**
     * Mengakhiri sesi pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
