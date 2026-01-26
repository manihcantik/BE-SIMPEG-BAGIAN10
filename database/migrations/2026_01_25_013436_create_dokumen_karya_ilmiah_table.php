<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_karya_ilmiah', function (Blueprint $table) {
            $table->increments('id'); 
            
            // FK ke profile
            $table->unsignedInteger('profile_id');
            $table->foreign('profile_id')
                ->references('id')->on('profiles')
                ->cascadeOnDelete();

            // FK ke riwayat_karya_ilmiah
            $table->unsignedInteger('riwayat_karya_ilmiah_id');
            $table->foreign('riwayat_karya_ilmiah_id')
                ->references('id')->on('riwayat_karya_ilmiah')
                ->cascadeOnDelete();

            // Info dokumen
            $table->string('judul_dokumen');   // bisa judul file atau dokumen
            $table->string('nama_file');
            $table->string('path_file');

            // Audit
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_karya_ilmiah');
    }
};
