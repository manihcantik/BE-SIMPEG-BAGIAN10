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
        Schema::table('dokumen_jabatan', function (Blueprint $table) {

            // kolom FK (INT UNSIGNED)
            $table->unsignedInteger('riwayat_jabatan_id')
                  ->after('id');

            // relasi FK
            $table->foreign('riwayat_jabatan_id')
                  ->references('id')
                  ->on('riwayat_jabatan')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dokumen_jabatan', function (Blueprint $table) {

            // hapus FK dulu
            $table->dropForeign(['riwayat_jabatan_id']);

            // lalu hapus kolom
            $table->dropColumn('riwayat_jabatan_id');
        });
    }
};
