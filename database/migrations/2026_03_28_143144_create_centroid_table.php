<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCentroidTable extends Migration
{
    public function up()
    {
        Schema::create('centroid', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang'); // referensi ke barang
            $table->decimal('sa', 8, 6); // stok awal (normalized)
            $table->decimal('sk', 8, 6);
            $table->decimal('st', 8, 6);
            $table->decimal('tp', 8, 6);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('centroid');
    }
}