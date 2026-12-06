
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\ResepDokterController;
use App\Http\Controllers\ResepFarmasiController;
use App\Http\Controllers\PasienController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| AUTENTIKASI PENGGUNA
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Registrasi.
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    // Login.
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


/*
|--------------------------------------------------------------------------
| MODUL PENGGUNA YANG SUDAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard berdasarkan role.
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    // Logout.
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | MODUL FARMASI
    |--------------------------------------------------------------------------
    */

    Route::prefix('farmasi')
        ->name('farmasi.')
        ->group(function () {

            /*
            | MANAJEMEN OBAT
            */

            Route::get('/obat', [ObatController::class, 'index'])
                ->name('obat.index');

            Route::get('/obat/tambah', [ObatController::class, 'create'])
                ->name('obat.create');

            Route::post('/obat', [ObatController::class, 'store'])
                ->name('obat.store');

            Route::get('/obat/{obat}/edit', [ObatController::class, 'edit'])
                ->name('obat.edit');

            Route::put('/obat/{obat}', [ObatController::class, 'update'])
                ->name('obat.update');

            Route::patch('/obat/{obat}/nonaktifkan', [ObatController::class, 'destroy'])
                ->name('obat.destroy');

            Route::patch('/obat/{obat}/aktifkan-kembali', [ObatController::class, 'restore'])
                ->name('obat.restore');


            /*
            | MANAJEMEN STOK
            */

            Route::get('/stok/masuk', [StokController::class, 'createMasuk'])
                ->name('stok.masuk');

            Route::post('/stok/masuk', [StokController::class, 'storeMasuk'])
                ->name('stok.masuk.store');

            Route::get('/stok/batch', [StokController::class, 'indexBatch'])
                ->name('stok.batch');

            Route::get('/stok/keluar', [StokController::class, 'createKeluar'])
                ->name('stok.keluar');

            Route::post('/stok/keluar', [StokController::class, 'storeKeluar'])
                ->name('stok.keluar.store');

            Route::get('/stok/mutasi', [StokController::class, 'indexMutasi'])
                ->name('stok.mutasi');


            /*
            | RESEP MASUK FARMASI
            */

            Route::get('/resep', [ResepFarmasiController::class, 'index'])
                ->name('resep.index');

            Route::get('/resep/{resep}', [ResepFarmasiController::class, 'show'])
                ->name('resep.show');

            Route::post('/resep/{resep}/serahkan', [StokController::class, 'serahkanResep'])
                ->name('resep.serahkan');

        });


    /*
    |--------------------------------------------------------------------------
    | MODUL DOKTER
    |--------------------------------------------------------------------------
    */

    Route::prefix('dokter')
        ->name('dokter.')
        ->group(function () {

            // Dashboard dokter.
            Route::get('/dashboard', [DokterController::class, 'dashboard'])
                ->name('dashboard');


            // Manajemen pasien.
            Route::get('/pasien', [DokterController::class, 'indexPasien'])
                ->name('pasien.index');

            Route::get('/pasien/{pasien}', [DokterController::class, 'showPasien'])
                ->name('pasien.show');


            // Pemeriksaan pasien.
            Route::get(
                '/pasien/{pasien}/pemeriksaan/buat',
                [DokterController::class, 'createPemeriksaan']
            )->name('pasien.pemeriksaan.create');

            Route::post(
                '/pasien/{pasien}/pemeriksaan',
                [DokterController::class, 'storePemeriksaan']
            )->name('pasien.pemeriksaan.store');


            // Pembuatan resep dokter.
            Route::get(
                '/pemeriksaan/{pemeriksaan}/resep/buat',
                [ResepDokterController::class, 'create']
            )->name('resep.create');

            Route::post(
                '/pemeriksaan/{pemeriksaan}/resep',
                [ResepDokterController::class, 'store']
            )->name('resep.store');

        });


    /*
    |--------------------------------------------------------------------------
    | MODUL PASIEN
    |--------------------------------------------------------------------------
    */

    Route::prefix('pasien')
        ->name('pasien.')
        ->group(function () {

            // Resep saya.
            Route::get(
                '/resep',
                [PasienController::class, 'resepSaya']
            )->name('resep.index');


            // Informasi obat.
            Route::get(
                '/informasi-obat',
                [PasienController::class, 'informasiObat']
            )->name('obat.index');


            // Riwayat pemeriksaan.
            Route::get(
                '/riwayat-pemeriksaan',
                [PasienController::class, 'riwayatPemeriksaan']
            )->name('riwayat.index');

        });

});
