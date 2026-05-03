<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProsesTable extends Migration
{
    public function up()
    {
        Schema::create('proses', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang');
            $table->string('nama_barang');
            $table->decimal('distance', 10, 6);
            $table->integer('cluster');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('proses');
    }
}