<?php
// database/migrations/xxxx_create_barang_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangTable extends Migration
{
    public function up()
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->string('kode')->primary();
            $table->string('nama');
            $table->integer('stok_awal');
            $table->integer('stok_keluar');
            $table->integer('sisa_stok');
            $table->decimal('tingkat_penjualan', 5, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('barang');
    }
}