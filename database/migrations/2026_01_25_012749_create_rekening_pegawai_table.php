<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dokumen_pendidikan', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('riwayat_pendidikan_id');
            $table->foreign('riwayat_pendidikan_id')
                ->references('id')
                ->on('riwayat_pendidikan')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('tipe_dokumen_id'); // IJAZAH
            $table->foreign('tipe_dokumen_id')
                ->references('id')
                ->on('tipe_dokumen');

            $table->string('file_path');
            $table->string('nama_file')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_pendidikan_php');
    }
};
