<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_tugas_tambahan', function (Blueprint $table) {
            $table->increments('id'); // INT UNSIGNED

            $table->unsignedInteger('riwayat_jabatan_id');
            $table->unsignedInteger('tugas_tambahan_id');

            $table->date('tmt_mulai');
            $table->date('tmt_selesai')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unsignedTinyInteger('created_by')->nullable();
            $table->unsignedTinyInteger('updated_by')->nullable();
            $table->unsignedTinyInteger('deleted_by')->nullable();

            // Foreign Key
            $table->foreign('riwayat_jabatan_id')
                  ->references('id')
                  ->on('riwayat_jabatan')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_tugas_tambahan');
    }
};
