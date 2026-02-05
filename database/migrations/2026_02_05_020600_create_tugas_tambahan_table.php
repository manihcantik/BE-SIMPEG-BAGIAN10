<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tugas_tambahan', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_tugas');
            $table->integer('unit_kerja_id'); // integer biasa
            $table->text('keterangan')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unsignedTinyInteger('created_by')->nullable();
            $table->unsignedTinyInteger('updated_by')->nullable();
            $table->unsignedTinyInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_tambahan');
    }
};
