<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pangkat', function (Blueprint $table) {
            $table->increments('id'); // INT UNSIGNED

            // ===== relasi utama =====
            $table->unsignedInteger('profile_id')->nullable();
            $table->unsignedInteger('pangkat_id');
            $table->unsignedInteger('jabatan_id')->nullable(); // jabatan saat pangkat
            $table->foreign('profile_id')
                  ->references('id')->on('profiles')
                  ->cascadeOnDelete();
            $table->foreign('pangkat_id')
                  ->references('id')->on('pangkat')
                  ->restrictOnDelete();
            $table->foreign('jabatan_id')
                  ->references('id')->on('jabatan')
                  ->nullOnDelete();

            // ===== SK pangkat =====
            $table->string('no_sk');          // nomor SK
            $table->date('tanggal_sk');       // tanggal SK
            $table->date('tmt_sk');           // mulai SK / pangkat
            $table->date('tmt_selesai')->nullable();
            $table->string('no_pak')->nullable();     // nomor PAK
            $table->decimal('nilai_pak', 8, 2)->nullable(); // nilai PAK
            $table->string('dokumen_pak')->nullable(); // file SK / PAK

            // ===== masa kerja =====
            $table->unsignedTinyInteger('masa_kerja_tahun')->nullable();
            $table->unsignedTinyInteger('masa_kerja_bulan')->nullable();

            $table->text('keterangan')->nullable(); // catatan tambahan

            // ===== status aktif =====
            $table->boolean('is_aktif')->default(true);

            // ===== audit =====
            $table->timestamps();
            $table->softDeletes();

            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();

            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pangkat');
    }
};
