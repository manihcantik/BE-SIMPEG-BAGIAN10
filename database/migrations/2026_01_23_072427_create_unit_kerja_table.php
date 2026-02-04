<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_kerja', function (Blueprint $table) {
            $table->increments('id');

            $table->string('nama_unit');
            $table->string('jenis_unit');

            // self reference
            $table->unsignedInteger('parent_id')->nullable();
            $table->foreign('parent_id')
                  ->references('id')
                  ->on('unit_kerja')
                  ->nullOnDelete(); // ⬅️ penting untuk soft delete

            $table->timestamps();
            $table->softDeletes(); // deleted_at

            // audit user
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_kerja');
    }
};
