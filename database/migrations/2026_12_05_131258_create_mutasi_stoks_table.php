<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasi_stoks', function (Blueprint $table) {

            $table->id();

            // Relasi dengan batch obat
            $table->foreignId('batch_obat_id')
                ->constrained('batch_obats')
                ->restrictOnDelete();

            // Petugas yang melakukan transaksi
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Jenis transaksi: masuk atau keluar
            $table->string('jenis', 20);

            // Jumlah obat yang berubah
            $table->unsignedInteger('jumlah');

            // Stok sebelum transaksi
            $table->unsignedInteger('stok_sebelum');

            // Stok setelah transaksi
            $table->unsignedInteger('stok_sesudah');

            // Waktu transaksi
            $table->dateTime('tanggal_transaksi');

            // Keterangan tambahan
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index(['jenis', 'tanggal_transaksi']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_stoks');
    }
};
