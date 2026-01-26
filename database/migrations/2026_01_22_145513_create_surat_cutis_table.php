<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_cutis', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('cuti_id');
            $table->string('nomor_surat')->unique();
            $table->date('tanggal_surat');
            $table->string('file_pdf');

            // audit
            $table->timestamps();
            $table->softDeletes();

            // foreign key (optional tapi sangat disarankan)
            $table->foreign('cuti_id')
                  ->references('id')
                  ->on('cutis')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_cutis');
    }
};
