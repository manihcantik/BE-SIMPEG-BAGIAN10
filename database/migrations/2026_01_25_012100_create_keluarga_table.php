<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keluarga', function (Blueprint $table) {
            $table->increments('id');

            // Foreign key ke profile
            $table->unsignedInteger('profile_id');
            $table->foreign('profile_id')
                ->references('id')->on('profiles')
                ->cascadeOnDelete();

            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('pekerjaan')->nullable();

            $table->enum('hubungan', [
                'suami','istri','anak','ayah','ibu','ayah_mertua','ibu_mertua'
            ]);

            $table->unsignedTinyInteger('status_kawin')->nullable();
            $table->foreign('status_kawin')
                ->references('id')->on('status_kawin')
                ->cascadeOnDelete();

            $table->enum('status_anak', ['kandung','angkat','tiri'])->nullable();
            $table->boolean('tertanggung')->default(false);

            $table->string('keterangan_anak')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keluarga');
    }
};
