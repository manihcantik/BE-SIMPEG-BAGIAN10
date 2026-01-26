<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('golongan', function (Blueprint $table) {
            $table->increments('id'); // Primary Key
            $table->string('nama_golongan'); // Contoh: III/a, IV/b

            // Audit
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('golongan');
    }
};
