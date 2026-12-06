<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Obat extends Model
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MODEL
    |--------------------------------------------------------------------------
    */

    protected $table = 'obats';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'kategori',
        'bentuk_sediaan',
        'satuan',
        'stok_minimum',
        'keterangan',
        'aktif',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTING DATA
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'stok_minimum' => 'integer',
            'aktif' => 'boolean',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE BATCH OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Satu obat dapat memiliki banyak batch stok.
     */
    public function batchObats(): HasMany
    {
        return $this->hasMany(
            BatchObat::class,
            'obat_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE DETAIL RESEP
    |--------------------------------------------------------------------------
    */

    /**
     * Satu obat dapat digunakan dalam banyak detail resep.
     */
    public function resepDetails(): HasMany
    {
        return $this->hasMany(
            ResepDetail::class,
            'obat_id',
            'id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI KE RIWAYAT MUTASI STOK
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil seluruh riwayat mutasi
     * melalui batch-batch milik obat.
     */
    public function mutasiStoks(): HasManyThrough
    {
        return $this->hasManyThrough(
            MutasiStok::class,
            BatchObat::class,
            'obat_id',
            'batch_obat_id',
            'id',
            'id'
        );
    }
}
