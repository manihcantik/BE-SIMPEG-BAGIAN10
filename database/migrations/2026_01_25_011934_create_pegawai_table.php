<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->increments('id');

            // relasi ke user (login)
            $table->unsignedInteger('user_id')->nullable()->unique();
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->cascadeOnDelete();

            // relasi ke profile (biodata)
            $table->unsignedInteger('profile_id')->unique();
            $table->foreign('profile_id')
                  ->references('id')
                  ->on('profiles')
                  ->cascadeOnDelete();

            // jenis pegawai (ASN, PPPK, Non ASN, dll)
            $table->unsignedTinyInteger('jenis_pegawai_id')->nullable();
            $table->foreign('jenis_pegawai_id')
                  ->references('id')
                  ->on('jenis_pegawai')
                  ->nullOnDelete();

            // status kepegawaian (PNS, Kontrak, Tetap, dll)
            $table->unsignedTinyInteger('status_kepegawaian_id')->nullable();
            $table->foreign('status_kepegawaian_id')
                  ->references('id')
                  ->on('status_kepegawaian')
                  ->nullOnDelete();

            // golongan (III/a, III/b, IV/a, dll)
            $table->unsignedInteger('golongan_id')->nullable();
            $table->foreign('golongan_id')
                  ->references('id')
                  ->on('golongan')
                  ->nullOnDelete();

            // pangkat (Penata, Pembina, dll)
            $table->unsignedInteger('pangkat_id')->nullable();
            $table->foreign('pangkat_id')
                  ->references('id')
                  ->on('pangkat')
                  ->nullOnDelete();

            // jabatan struktural / fungsional
            $table->unsignedInteger('jabatan_id')->nullable();
            $table->foreign('jabatan_id')
                  ->references('id')
                  ->on('jabatan')
                  ->nullOnDelete();

            // unit kerja (fakultas / biro / prodi)
            $table->unsignedInteger('unit_kerja_id')->nullable();
            $table->foreign('unit_kerja_id')
                  ->references('id')
                  ->on('unit_kerja')
                  ->nullOnDelete();

            // audit
            $table->timestamps();
            $table->softDeletes();

            $table->unsignedInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();

            $table->unsignedInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();

            $table->unsignedInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
