<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_jabatan', function (Blueprint $table) {
            $table->id();

            // FK ke tipe_dokumen
            $table->unsignedTinyInteger('tipe_dokumen_id')->index();

            $table->string('path_file', 255);
            $table->string('nama_file', 255)->nullable();

            // audit trail
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->unsignedBigInteger('deleted_by')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tipe_dokumen_id')
                ->references('id')
                ->on('tipe_dokumen');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_jabatan');
    }
};
