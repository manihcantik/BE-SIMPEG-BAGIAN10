<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desa_kelurahan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama_desa_kelurahan');
    
            $table->unsignedInteger('kecamatan_id');

            $table->timestamps();
            $table->softDeletes();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->foreign('kecamatan_id')
                ->references('id')
                ->on('kecamatan')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desa_kelurahan');
    }
};
