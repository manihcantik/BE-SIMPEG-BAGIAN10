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
       Schema::create('manajemen_admin', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('user_id')->unique();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            $table->unsignedTinyInteger('role_id'); // admin_fakultas / admin_rektorat
            $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();

            $table->unsignedInteger('unit_kerja_id')->nullable(); // fakultas atau rektorat
            $table->foreign('unit_kerja_id')->references('id')->on('unit_kerja')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manajemen_admin');
    }
};
