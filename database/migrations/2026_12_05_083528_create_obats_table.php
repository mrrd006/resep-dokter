
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {

            $table->id();

            $table->string('kode_obat', 30)->unique();

            $table->string('nama_obat', 150);

            $table->string('kategori', 100)->nullable();

            $table->string('bentuk_sediaan', 50);

            $table->string('satuan', 30);

            $table->unsignedInteger('stok_minimum')->default(0);

            $table->text('keterangan')->nullable();

            $table->boolean('aktif')->default(true);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
