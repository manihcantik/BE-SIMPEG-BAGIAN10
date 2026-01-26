<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamat_1', function (Blueprint $table) {
            $table->id(); // bigInt PK

            // FK ke desa_kelurahan (bigInt)
            $table->foreignId('desa_kelurahan_id')
                  ->constrained('desa_kelurahan')
                  ->cascadeOnDelete();

            // detail alamat
            $table->string('nama_alamat');

            $table->timestamps();
            $table->softDeletes();

            // audit trail
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat_1');
    }
};
