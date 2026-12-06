<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MODEL
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'nomor_rm',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_telepon',
        'alamat',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTING DATA
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE USER
    |--------------------------------------------------------------------------
    */

    /**
     * Setiap profil pasien terhubung dengan satu akun pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE PEMERIKSAAN
    |--------------------------------------------------------------------------
    */

    /**
     * Satu pasien dapat memiliki banyak riwayat pemeriksaan.
     */
    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(
            Pemeriksaan::class,
            'pasien_id',
            'id'
        );
    }
}
