<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tipe_dokumen', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('kode_tipe')->unique();
            $table->string('nama_tipe');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tipe_dokumen');
    }
};