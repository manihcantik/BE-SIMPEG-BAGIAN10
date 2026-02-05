<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tugas_tambahan', function (Blueprint $table) {
            $table->increments('id'); // INT UNSIGNED AUTO_INCREMENT

            $table->string('nama_tugas');

            $table->unsignedInteger('profile_id');     
            $table->unsignedInteger('unit_kerja_id');  
            $table->text('keterangan')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unsignedTinyInteger('created_by')->nullable();
            $table->unsignedTinyInteger('updated_by')->nullable();
            $table->unsignedTinyInteger('deleted_by')->nullable();

            // FK ke profile
            $table->foreign('profile_id')
                  ->references('id')
                  ->on('profiles')
                  ->onDelete('cascade');

            // FK ke unit kerja
            $table->foreign('unit_kerja_id')
                  ->references('id')
                  ->on('unit_kerja')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_tambahan');
    }
};
