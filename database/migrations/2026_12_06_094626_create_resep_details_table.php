<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep_details', function (Blueprint $table) {
            $table->id();

            // Relasi resep
            $table->foreignId('resep_id')
                ->constrained('reseps')
                ->restrictOnDelete();

            // Relasi master obat
            $table->foreignId('obat_id')
                ->constrained('obats')
                ->restrictOnDelete();

            // Aturan penggunaan obat
            $table->string('dosis', 100);
            $table->string('frekuensi', 100);
            $table->text('aturan_pakai');

            // Jumlah obat yang diresepkan
            $table->unsignedInteger('jumlah');
            $table->string('satuan', 30);

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index('obat_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep_details');
    }
};
