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
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id'); // INT UNSIGNED AUTO_INCREMENT

            $table->string('username')->unique();

            // email boleh null, tapi kalau ada tetap harus unik
            $table->string('email')->nullable()->unique();

            $table->string('password');

            // relasi ke profile (biodata)
            $table->unsignedInteger('profile_id')->nullable()->unique();
            // FK ke profiles ditambahkan nanti di migration terpisah

            $table->unsignedTinyInteger('role_id');
            $table->boolean('is_active')->default(true);

            $table->rememberToken();

            // audit
            $table->timestamps();
            $table->softDeletes();

            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();

            // FK ke roles
            $table->foreign('role_id')
                  ->references('id')
                  ->on('roles')
                  ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
