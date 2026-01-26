<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_jabatan', function (Blueprint $table) {
            $table->increments('id'); // INT UNSIGNED

            // ===== relasi utama =====
            $table->unsignedInteger('profile_id')->nullable();
            $table->unsignedInteger('jabatan_id');
            $table->unsignedInteger('unit_kerja_id');
            $table->unsignedInteger('pangkat_id');

            // ===== jabatan detail =====
            $table->string('bidang_studi')->nullable();
            $table->text('keterangan_jabatan')->nullable();

            // ===== diperbantukan =====
            $table->boolean('is_diperbantukan')->default(false);
            $table->text('keterangan_diperbantukan')->nullable();

            // ===== tunjangan =====
            $table->decimal('tunjangan_jabatan', 15, 2)->nullable();

            // ===== SK =====
            $table->string('no_sk');
            $table->date('tanggal_sk');
            $table->date('tmt_jabatan'); // TMT SK / mulai jabatan

            // ===== dokumen =====
            $table->string('dokumen_jabatan')->nullable(); // path file

            // ===== status aktif =====
            $table->boolean('is_aktif')->default(true);

            // ===== audit =====
            $table->timestamps();
            $table->softDeletes();

            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();

            // ===== foreign key =====
            $table->foreign('profile_id')
                  ->references('id')->on('profiles')
                  ->cascadeOnDelete();

            $table->foreign('jabatan_id')
                  ->references('id')->on('jabatan')
                  ->restrictOnDelete();

            $table->foreign('unit_kerja_id')
                  ->references('id')->on('unit_kerja')
                  ->restrictOnDelete();

            $table->foreign('pangkat_id')
                  ->references('id')->on('pangkat')
                  ->restrictOnDelete();

            $table->foreign('created_by')
                  ->references('id')->on('users')
                  ->nullOnDelete();

            $table->foreign('updated_by')
                  ->references('id')->on('users')
                  ->nullOnDelete();

            $table->foreign('deleted_by')
                  ->references('id')->on('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_jabatan');
    }
};
