<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_pegawai', function (Blueprint $table) {
            $table->tinyIncrements('id'); // tiny integer auto increment
            $table->string('nama')->unique(); // nama jenis pegawai

            // audit timestamps
            $table->timestamps();
            $table->softDeletes();

            // audit user
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_pegawai');
    }
};
