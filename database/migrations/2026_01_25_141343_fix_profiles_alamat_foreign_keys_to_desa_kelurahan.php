<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixProfilesAlamatForeignKeysToDesaKelurahan extends Migration
{
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Hapus foreign key lama
            $table->dropForeign(['alamat_1_id']);
            $table->dropForeign(['alamat_2_id']);

            // Tambahkan foreign key baru ke desa_kelurahan
            $table->foreign('alamat_1_id')->references('id')->on('desa_kelurahan')->onDelete('set null');
            $table->foreign('alamat_2_id')->references('id')->on('desa_kelurahan')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Kembalikan ke kondisi semula (jika perlu rollback)
            $table->dropForeign(['alamat_1_id']);
            $table->dropForeign(['alamat_2_id']);

            // Jika ingin kembali ke alamat_1, pastikan tabel itu ada
            $table->foreign('alamat_1_id')->references('id')->on('alamat_1')->onDelete('set null');
            $table->foreign('alamat_2_id')->references('id')->on('alamat_1')->onDelete('set null');
        });
    }
}