<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pangkat', function (Blueprint $table) {
            $table->increments('id'); // Primary Key
            $table->string('kode_pangkat')->unique();
            $table->string('nama_pangkat');
            $table->unsignedInteger('golongan_id')->nullable(); // Hanya 1 kolom, tipe sama dengan golongan.id

            // Audit
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();

            // Foreign key ke golongan
            $table->foreign('golongan_id')
                  ->references('id')
                  ->on('golongan')
                  ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pangkat');
    }
};
