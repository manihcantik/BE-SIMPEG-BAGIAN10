<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->increments('id'); // INT UNSIGNED

            $table->string('nip')->unique();

            // ===== nama & gelar =====
            $table->string('gelar_depan_1', 50)->nullable();
            $table->string('gelar_depan_2', 50)->nullable();
            $table->string('nama_lengkap');
            $table->string('gelar_belakang', 100)->nullable();

            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);

            // ===== relasi master =====
            $table->unsignedTinyInteger('agama_id')->nullable();
            $table->foreign('agama_id')->references('id')->on('agama')->nullOnDelete();

            $table->unsignedTinyInteger('pendidikan_id')->nullable();
            $table->foreign('pendidikan_id')->references('id')->on('pendidikan')->nullOnDelete();

            $table->unsignedTinyInteger('status_kawin_id')->nullable();
            $table->foreign('status_kawin_id')->references('id')->on('status_kawin')->nullOnDelete();

            // ===== alamat =====
            $table->foreignId('alamat_1_id')
                ->nullable()
                ->constrained('alamat_1')
                ->nullOnDelete();

            $table->foreignId('alamat_2_id')
                ->nullable()
                ->constrained('alamat_2')
                ->nullOnDelete();

            // ===== lainnya =====
            $table->string('kode_pos')->nullable();
            $table->string('telepon')->nullable();
            $table->date('tmt_cpns')->nullable();
            $table->date('tmt_pns')->nullable();

            $table->unsignedInteger('bank_id')->nullable();
            $table->foreign('bank_id')->references('id')->on('bank')->nullOnDelete();

            $table->unsignedTinyInteger('golongan_darah_id')->nullable();
            $table->foreign('golongan_darah_id')->references('id')->on('golongan_darah')->nullOnDelete();

            // ===== audit =====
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
        Schema::dropIfExists('profiles');
    }
};
