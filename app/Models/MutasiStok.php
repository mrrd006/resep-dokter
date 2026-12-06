<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiStok extends Model
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MODEL
    |--------------------------------------------------------------------------
    */

    protected $table = 'mutasi_stoks';

    protected $fillable = [
        'batch_obat_id',
        'user_id',
        'jenis',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'tanggal_transaksi',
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
            'jumlah' => 'integer',
            'stok_sebelum' => 'integer',
            'stok_sesudah' => 'integer',
            'tanggal_transaksi' => 'datetime',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE BATCH OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Setiap mutasi berasal dari satu batch obat.
     */
    public function batchObat(): BelongsTo
    {
        return $this->belongsTo(
            BatchObat::class,
            'batch_obat_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE PETUGAS
    |--------------------------------------------------------------------------
    */

    /**
     * Mengetahui petugas yang melakukan transaksi stok.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}
