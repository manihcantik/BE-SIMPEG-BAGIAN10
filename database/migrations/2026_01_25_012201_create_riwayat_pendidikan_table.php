<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pendidikan', function (Blueprint $table) {
            $table->increments('id');

            // ===== RELASI UTAMA =====
            $table->unsignedInteger('profile_id');
            $table->foreign('profile_id')
                  ->references('id')
                  ->on('profiles')
                  ->cascadeOnDelete();

            // ===== JENJANG (FK) =====
            $table->unsignedTinyInteger('pendidikan_id');
            $table->foreign('pendidikan_id')
                  ->references('id')
                  ->on('pendidikan')
                  ->restrictOnDelete();

            // ===== DATA PENDIDIKAN =====
            $table->string('nama_institusi', 150);
            $table->string('fakultas', 100)->nullable();
            $table->string('program_studi', 100)->nullable();

            $table->year('tahun_mulai')->nullable();
            $table->year('tahun_lulus')->nullable();

            $table->string('nomor_ijazah', 100)->nullable();
            $table->string('kota_pendidikan', 100)->nullable();
            $table->string('penandatangan_ijazah', 100)->nullable();

            // ===== CATATAN =====
            $table->text('keterangan')->nullable();

            // ===== AUDIT =====
            $table->timestamps();
            $table->softDeletes();

            $table->unsignedInteger('created_by')->nullable();
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();

            $table->unsignedInteger('updated_by')->nullable();
            $table->foreign('updated_by')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();

            $table->unsignedInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pendidikan');
    }
};
