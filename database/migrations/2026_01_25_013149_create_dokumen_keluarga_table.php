<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_keluarga', function (Blueprint $table) {
            $table->increments('id'); 
            
            // FK ke profile
            $table->unsignedInteger('profile_id');
            $table->foreign('profile_id')
                ->references('id')->on('profiles')
                ->cascadeOnDelete();

            // FK ke keluarga
            $table->unsignedInteger('keluarga_id')->nullable();
            $table->foreign('keluarga_id')
                ->references('id')->on('keluarga')
                ->cascadeOnDelete();

            // FK ke tipe dokumen
            $table->unsignedTinyInteger('tipe_dokumen_id');
            $table->foreign('tipe_dokumen_id')
                ->references('id')->on('tipe_dokumen')
                ->restrictOnDelete();

            // Info dokumen
            $table->string('nomor_dokumen')->nullable();
            $table->string('nama_file');
            $table->string('path_file');

            // Audit
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_keluarga');
    }
};
