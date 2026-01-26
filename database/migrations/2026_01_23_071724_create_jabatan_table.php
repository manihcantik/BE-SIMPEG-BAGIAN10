<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan', function (Blueprint $table) {
            $table->increments('id'); 

            $table->string('kode_jabatan')->unique();
            $table->string('nama_jabatan');

            $table->unsignedTinyInteger('jenis_jabatan_id');
            $table->unsignedInteger('golongan_id');
            $table->unsignedTinyInteger('kelas_jabatan');

            $table->decimal('tunjangan_jabatan', 12, 2);
            $table->text('keterangan')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // audit user
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();

            // foreign key
            $table->foreign('jenis_jabatan_id')
                  ->references('id')
                  ->on('jenis_jabatan')
                  ->onDelete('restrict');

            $table->foreign('golongan_id')
                  ->references('id')
                  ->on('golongan')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan');
    }
};
