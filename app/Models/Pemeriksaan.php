<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemeriksaan extends Model
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MODEL
    |--------------------------------------------------------------------------
    */

    protected $table = 'pemeriksaans';

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'tanggal_pemeriksaan',
        'keluhan',
        'tekanan_darah',
        'suhu_tubuh',
        'berat_badan',
        'tinggi_badan',
        'diagnosis',
        'catatan_dokter',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTING DATA
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'datetime',
            'suhu_tubuh' => 'decimal:1',
            'berat_badan' => 'decimal:2',
            'tinggi_badan' => 'decimal:2',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE PASIEN
    |--------------------------------------------------------------------------
    */

    /**
     * Setiap pemeriksaan dimiliki oleh satu pasien.
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(
            Pasien::class,
            'pasien_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE DOKTER
    |--------------------------------------------------------------------------
    */

    /**
     * Setiap pemeriksaan dilakukan oleh satu dokter.
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'dokter_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE RESEP
    |--------------------------------------------------------------------------
    */

    /**
     * Satu pemeriksaan memiliki maksimal satu resep.
     */
    public function resep(): HasOne
    {
        return $this->hasOne(
            Resep::class,
            'pemeriksaan_id',
            'id'
        );
    }
}
