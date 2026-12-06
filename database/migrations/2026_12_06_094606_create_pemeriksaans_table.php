<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();

            // Relasi pasien
            $table->foreignId('pasien_id')
                ->constrained('pasiens')
                ->restrictOnDelete();

            // Relasi dokter
            $table->foreignId('dokter_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('tanggal_pemeriksaan');

            // Keluhan pasien
            $table->text('keluhan');

            // Tanda vital
            $table->string('tekanan_darah', 20)->nullable();
            $table->decimal('suhu_tubuh', 4, 1)->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();

            // Hasil pemeriksaan
            $table->text('diagnosis');
            $table->text('catatan_dokter')->nullable();

            $table->timestamps();

            $table->index('tanggal_pemeriksaan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
