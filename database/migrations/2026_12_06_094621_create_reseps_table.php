<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reseps', function (Blueprint $table) {
            $table->id();

            // Satu pemeriksaan memiliki maksimal satu resep
            $table->foreignId('pemeriksaan_id')
                ->unique()
                ->constrained('pemeriksaans')
                ->restrictOnDelete();

            $table->string('nomor_resep', 40)->unique();

            $table->date('tanggal_resep');

            // Status proses farmasi
            $table->string('status', 30)->default('menunggu');

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reseps');
    }
};
