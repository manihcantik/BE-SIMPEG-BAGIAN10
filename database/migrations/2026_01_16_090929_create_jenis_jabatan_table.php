<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jenis_jabatan', function (Blueprint $table) {
            $table->tinyIncrements('id'); // Primary Key
            $table->string('nama_jenis'); // Nama jenis jabatan (Fungsional, Struktural, Teknis, Pendukung)

            
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jenis_jabatan');
    }
};
