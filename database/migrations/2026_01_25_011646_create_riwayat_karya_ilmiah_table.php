<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_karya_ilmiah', function (Blueprint $table) {
            $table->increments('id'); // INT UNSIGNED

            // ===== relasi utama =====
            $table->unsignedInteger('profile_id');
            $table->foreign('profile_id')
                  ->references('id')->on('profiles')
                  ->cascadeOnDelete();

            // ===== data karya ilmiah =====
            $table->string('jenis_karya');      // artikel, jurnal, prosiding, dll
            $table->year('tahun')->nullable();  
            $table->string('judul');            
            $table->string('no_karya_ilmiah')->nullable(); // nomor resmi karya
            $table->string('penyelenggara')->nullable();   // lembaga / institusi
          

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
        Schema::dropIfExists('riwayat_karya_ilmiah');
    }
};
