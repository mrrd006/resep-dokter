<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /*
    |--------------------------------------------------------------------------
    | TRAITS
    |--------------------------------------------------------------------------
    */

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;


    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];


    /*
    |--------------------------------------------------------------------------
    | ATRIBUT TERSEMBUNYI
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTING DATA
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE PROFIL PASIEN
    |--------------------------------------------------------------------------
    */

    /**
     * Satu akun pengguna memiliki maksimal satu profil pasien.
     */
    public function pasien(): HasOne
    {
        return $this->hasOne(
            Pasien::class,
            'user_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE PEMERIKSAAN DOKTER
    |--------------------------------------------------------------------------
    */

    /**
     * Satu dokter dapat memiliki banyak riwayat pemeriksaan.
     */
    public function pemeriksaanDokter(): HasMany
    {
        return $this->hasMany(
            Pemeriksaan::class,
            'dokter_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE MUTASI STOK
    |--------------------------------------------------------------------------
    */

    /**
     * Satu petugas dapat melakukan banyak transaksi mutasi stok.
     */
    public function mutasiStoks(): HasMany
    {
        return $this->hasMany(
            MutasiStok::class,
            'user_id',
            'id'
        );
    }
}
