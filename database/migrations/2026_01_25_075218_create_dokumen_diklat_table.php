<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_diklat', function (Blueprint $table) {
            $table->increments('id');

            // ===== FK ke profile =====
            $table->unsignedInteger('profile_id');
            $table->foreign('profile_id')
                  ->references('id')
                  ->on('profiles')
                  ->cascadeOnDelete();

            // ===== FK ke diklat =====
            $table->unsignedInteger('diklat_id');
            $table->foreign('diklat_id')
                  ->references('id')
                  ->on('diklat')
                  ->cascadeOnDelete();

            // ===== INFO DOKUMEN =====
            $table->string('judul_dokumen', 150)->nullable(); // misal: Sertifikat Diklat
            $table->string('nama_file', 255);
            $table->string('path_file', 255);

            // ===== AUDIT =====
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_diklat');
    }
};
