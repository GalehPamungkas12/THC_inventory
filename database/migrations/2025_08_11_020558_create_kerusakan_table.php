<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKerusakanTable extends Migration
{
    public function up()
    {
        Schema::create('kerusakan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 50); // harus sama tipe dan panjang dengan kode_inventaris_barang di data_barang
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('kode_barang')
                ->references('kode_inventaris_barang')
                ->on('data_barang')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kerusakan');
    }
}
