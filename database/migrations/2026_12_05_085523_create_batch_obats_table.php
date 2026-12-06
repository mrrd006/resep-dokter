
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_obats', function (Blueprint $table) {

            $table->id();

            $table->foreignId('obat_id')
                ->constrained('obats')
                ->restrictOnDelete();

            $table->string('nomor_batch', 50);

            $table->date('tanggal_masuk');

            $table->date('tanggal_kedaluwarsa');

            $table->unsignedInteger('jumlah_awal');

            $table->unsignedInteger('stok_tersedia');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['obat_id', 'nomor_batch'],
                'obat_nomor_batch_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_obats');
    }
};
