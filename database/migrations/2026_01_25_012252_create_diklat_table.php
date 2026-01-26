<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diklat', function (Blueprint $table) {
            $table->increments('id');

            // ===== RELASI UTAMA =====
            $table->unsignedInteger('profile_id');
            $table->foreign('profile_id')
                  ->references('id')
                  ->on('profiles')
                  ->cascadeOnDelete();

            // ===== DATA DIKLAT =====
            $table->string('nama_diklat', 150);
            $table->string('penyelenggara', 150)->nullable();
            $table->string('lokasi_diklat', 150)->nullable();

            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();

            $table->decimal('jumlah_jam', 6, 2)->nullable();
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
        Schema::dropIfExists('diklat');
    }
};
