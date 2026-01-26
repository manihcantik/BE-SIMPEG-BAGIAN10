<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('saldo_cutis', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('profile_id');
            $table->year('tahun');

            $table->unsignedTinyInteger('jatah_cuti')->default(12);
            $table->unsignedTinyInteger('sisa_cuti');

            $table->timestamps();

            $table->unique(['profile_id', 'tahun']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saldo_cutis');
    }
};
