<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResepDetail extends Model
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MODEL
    |--------------------------------------------------------------------------
    */

    protected $table = 'resep_details';

    protected $fillable = [
        'resep_id',
        'obat_id',
        'dosis',
        'frekuensi',
        'aturan_pakai',
        'jumlah',
        'satuan',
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
            'jumlah' => 'integer',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE RESEP
    |--------------------------------------------------------------------------
    */

    /**
     * Setiap detail obat merupakan bagian dari satu resep.
     */
    public function resep(): BelongsTo
    {
        return $this->belongsTo(
            Resep::class,
            'resep_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Setiap detail resep mengacu pada satu jenis obat.
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(
            Obat::class,
            'obat_id',
            'id'
        );
    }
}
