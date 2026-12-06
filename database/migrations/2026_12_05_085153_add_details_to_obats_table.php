
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {

            $table->string('kode_obat', 30)->unique();

            $table->string('nama_obat', 150);

            $table->string('kategori', 100)->nullable();

            $table->string('bentuk_sediaan', 50);

            $table->string('satuan', 30);

            $table->unsignedInteger('stok_minimum')->default(0);

            $table->text('keterangan')->nullable();

            $table->boolean('aktif')->default(true);

        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {

            $table->dropUnique(['kode_obat']);

            $table->dropColumn([
                'kode_obat',
                'nama_obat',
                'kategori',
                'bentuk_sediaan',
                'satuan',
                'stok_minimum',
                'keterangan',
                'aktif'
            ]);

        });
    }
};
