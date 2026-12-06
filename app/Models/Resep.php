<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resep extends Model
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MODEL
    |--------------------------------------------------------------------------
    */

    protected $table = 'reseps';

    protected $fillable = [
        'pemeriksaan_id',
        'nomor_resep',
        'tanggal_resep',
        'status',
        'catatan',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTING DATA
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'tanggal_resep' => 'date',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE PEMERIKSAAN
    |--------------------------------------------------------------------------
    */

    /**
     * Setiap resep berasal dari satu pemeriksaan dokter.
     */
    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(
            Pemeriksaan::class,
            'pemeriksaan_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE DETAIL RESEP
    |--------------------------------------------------------------------------
    */

    /**
     * Satu resep dapat memiliki banyak rincian obat.
     */
    public function details(): HasMany
    {
        return $this->hasMany(
            ResepDetail::class,
            'resep_id',
            'id'
        );
    }
}
