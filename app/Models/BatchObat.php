<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BatchObat extends Model
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MODEL
    |--------------------------------------------------------------------------
    */

    protected $table = 'batch_obats';

    protected $fillable = [
        'obat_id',
        'nomor_batch',
        'tanggal_masuk',
        'tanggal_kedaluwarsa',
        'jumlah_awal',
        'stok_tersedia',
        'keterangan',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTING DATA
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_kedaluwarsa' => 'date',
            'jumlah_awal' => 'integer',
            'stok_tersedia' => 'integer',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Setiap batch dimiliki oleh satu jenis obat.
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(
            Obat::class,
            'obat_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE MUTASI STOK
    |--------------------------------------------------------------------------
    */

    /**
     * Satu batch dapat memiliki banyak riwayat mutasi stok.
     */
    public function mutasiStoks(): HasMany
    {
        return $this->hasMany(
            MutasiStok::class,
            'batch_obat_id'
        );
    }
}
