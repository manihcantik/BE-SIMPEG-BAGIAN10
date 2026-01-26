<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_cutis', function (Blueprint $table) {
            $table->tinyIncrements('id');

            $table->string('kode', 10)->unique(); // CT, CB, CS, dll
            $table->string('nama_jenis');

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
        Schema::dropIfExists('jenis_cutis');
    }
};
