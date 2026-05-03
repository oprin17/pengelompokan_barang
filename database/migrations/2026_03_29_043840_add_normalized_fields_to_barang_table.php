<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNormalizedFieldsToBarangTable extends Migration
{
    public function up()
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->decimal('sa_norm', 10, 6)->nullable()->after('stok_awal');
            $table->decimal('sk_norm', 10, 6)->nullable()->after('stok_keluar');
            $table->decimal('st_norm', 10, 6)->nullable()->after('sisa_stok');
            $table->decimal('tp_norm', 10, 6)->nullable()->after('tingkat_penjualan');
        });
    }

    public function down()
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->dropColumn(['sa_norm', 'sk_norm', 'st_norm', 'tp_norm']);
        });
    }
}