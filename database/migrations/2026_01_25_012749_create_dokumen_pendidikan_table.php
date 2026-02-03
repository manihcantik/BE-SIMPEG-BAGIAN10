<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pendidikan', function (Blueprint $table) {
    $table->increments('id');

    $table->unsignedInteger('riwayat_pendidikan_id');
    $table->unsignedTinyInteger('tipe_dokumen_id');

    $table->string('path_file');
    $table->string('nama_file');

    $table->unsignedInteger('created_by')->nullable();
    $table->unsignedInteger('updated_by')->nullable();
    $table->unsignedInteger('deleted_by')->nullable();

    $table->timestamps();
    $table->softDeletes();

    $table->foreign('riwayat_pendidikan_id')
        ->references('id')->on('riwayat_pendidikan')
        ->cascadeOnDelete();

    $table->foreign('tipe_dokumen_id')
        ->references('id')->on('tipe_dokumen')
        ->restrictOnDelete();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pendidikan');
    }
};
